<?php

namespace App\Http\Controllers;

use App\Models\EvacuationSite;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ReportController extends Controller
{

public function landing()
    {
        $totalReports = Report::count();
        $totalCasualties = Report::sum('casualties');
        $totalEvacuations = EvacuationSite::where('status', 'Tersedia')->count();

        $bmkgLatest = Cache::remember('bmkg_autogempa', 300, function () {
            try {
                $res = Http::withoutVerifying()->timeout(8)
                    ->withHeaders(['User-Agent' => 'NorthernmostDisaster/1.0'])
                    ->get('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');
                return $res->successful() ? ($res->json()['Infogempa']['gempa'] ?? null) : null;
            } catch (\Exception $e) {
                return null;
            }
        });

        return view('landing', compact('totalReports', 'totalCasualties', 'totalEvacuations', 'bmkgLatest'));
    }
    
    public function index(Request $request)
    {
        $selectedType = $request->query('type', 'Semua');

        $query = Report::with('user')->latest();
        if ($selectedType !== 'Semua') {
            $query->where('disaster_type', $selectedType);
        }
        $reports = $query->get();
        $allReports = Report::latest()->get();
        $evacuationSites = EvacuationSite::orderBy('status', 'desc')->get();

        $totalCasualties = $allReports->sum('casualties');

        // API Resmi BMKG (cache 5 menit)
        $bmkgLatest = Cache::remember('bmkg_autogempa', 300, function () {
            try {
                $res = Http::timeout(8)->withHeaders(['User-Agent' => 'NorthernmostDisaster/1.0'])
                    ->get('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');
                return $res->successful() ? ($res->json()['Infogempa']['gempa'] ?? null) : null;
            } catch (\Exception $e) {
                return null;
            }
        });

        $bmkgWeatherAlerts = Cache::remember('bmkg_weather_alerts', 300, function () {
        try {
        $res = Http::withoutVerifying()->timeout(5)->get('https://www.bmkg.go.id/alerts/nowcast/id');
        if (!$res->successful()) return [];

        $xml = @simplexml_load_string($res->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml || !isset($xml->channel->item)) return [];

        $alerts = [];
        foreach ($xml->channel->item as $item) {
            $alerts[] = [
                'title' => (string) $item->title,
                'description' => strip_tags((string) $item->description),
                'pubDate' => (string) $item->pubDate,
                'link' => (string) $item->link,
            ];
            if (count($alerts) >= 5) break;
        }
        return $alerts;
    } catch (\Throwable $e) {
        return [];
    }
});

        // Simulasi MapReduce (rekap jumlah kejadian per jenis bencana)
        $mapped = $allReports->map(fn($item) => ['key' => $item->disaster_type, 'count' => 1]);
        $mapReduceSummary = $mapped->reduce(function ($carry, $item) {
            $key = $item['key'];
            $carry[$key] = ($carry[$key] ?? 0) + $item['count'];
            return $carry;
        }, []);

        return view('dashboard', compact(
            'reports', 'evacuationSites', 'totalCasualties',
            'bmkgLatest', 'bmkgWeatherAlerts', 'mapReduceSummary', 'selectedType'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'disaster_type' => 'required|string',
            'location' => 'required|string|max:150',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'severity' => 'required|string',
            'casualties' => 'nullable|integer|min:0',
            'damage_info' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:3072',
            'incident_date' => 'nullable|date',
        ]);

        // JIKA BUKAN ADMIN -> Kirim ke Telegram Admin untuk verifikasi anti-hoax
        if (auth()->user()->role !== 'admin') {
            $token = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');

            $caption = "🚨 <b>LAPORAN BENCANA MASUK (PERLU VERIFIKASI)</b>\n\n"
                . "<b>Pelapor:</b> " . auth()->user()->name . " (" . auth()->user()->email . ")\n"
                . "<b>Judul:</b> {$data['title']}\n"
                . "<b>Jenis:</b> {$data['disaster_type']}\n"
                . "<b>Dampak:</b> {$data['severity']}\n"
                . "<b>Lokasi:</b> {$data['location']}\n" 
                . "<b>Tanggal:</b> " . ($request->incident_date ?? date('Y-m-d')) . "\n"
                . "<b>Korban:</b> " . ($data['casualties'] ?? 0) . "\n"
                . "<b>Kerusakan:</b> " . ($data['damage_info'] ?? '-') . "\n"
                . "<b>Deskripsi:</b> " . ($data['description'] ?? '-');
               

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                Http::withoutVerifying()->timeout(10)
                    ->attach('photo', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                    ->post("https://api.telegram.org/bot{$token}/sendPhoto", [
                        'chat_id' => $chatId,
                        'caption' => $caption,
                        'parse_mode' => 'HTML',
                    ]);
            } else {
                Http::withoutVerifying()->timeout(10)
                    ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $caption,
                        'parse_mode' => 'HTML',
                    ]);
            }

            return back()->with('success', 'Laporan dikirim ke Admin');
        }

        // JIKA ADMIN -> Langsung Geocoding, upload ke Supabase Storage, & tampilkan di peta
        $lat = $data['latitude'] ?? null;
        $lng = $data['longitude'] ?? null;

        if (!$lat || !$lng) {
            $geo = $this->geocodeAddress($data['location']);
            $lat = $geo['lat'] ?? 4.1400;
            $lng = $geo['lng'] ?? 96.1300;
        }

        $photoUrl = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $supabaseUrl = rtrim(env('SUPABASE_URL'), '/');
            $bucket = env('SUPABASE_BUCKET', 'disaster-photos');
            $serviceKey = env('SUPABASE_SERVICE_KEY');

            $headers = ['apikey' => $serviceKey];
            if (!str_starts_with($serviceKey, 'sb_')) {
                $headers['Authorization'] = 'Bearer ' . $serviceKey;
            }

            $upload = Http::withHeaders($headers)
                ->withBody(file_get_contents($file->getRealPath()), $file->getMimeType())
                ->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$fileName}");

            if ($upload->successful()) {
                $photoUrl = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$fileName}";
            }
        }

        Report::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'disaster_type' => $data['disaster_type'],
            'location' => $data['location'],
            'incident_date' => $request->incident_date ?? date('Y-m-d'),
            'latitude' => $lat,
            'longitude' => $lng,
            'severity' => $data['severity'],
            'casualties' => $data['casualties'] ?? 0,
            'damage_info' => $data['damage_info'] ?? '-',
            'description' => $data['description'] ?? null,
            'photo_url' => $photoUrl,
            'status' => 'Menunggu',
        ]);

        return back()->with('success', 'Laporan berhasil diupload.');
    }

    public function updateStatus(Request $request, Report $report)
    {
        $request->validate(['status' => 'required|in:Menunggu,Ditangani,Selesai']);
        $report->update(['status' => $request->status]);
        return back()->with('success', 'Status laporan diperbarui.');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return back()->with('success', 'Laporan dihapus.');
    }

    public function storeEvacuation(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Penuh',
        ]);

        // Geocoding otomatis untuk alamat posko jika koordinat kosong
        if (empty($data['latitude']) || empty($data['longitude'])) {
            $geo = $this->geocodeAddress($data['address']);
            $data['latitude'] = $geo['lat'] ?? 4.1440;
            $data['longitude'] = $geo['lng'] ?? 96.1266;
        }

        EvacuationSite::create($data);

        return back()->with('success', 'Lokasi posko pengungsian berhasil ditambahkan!');
    }

    public function toggleEvacuation(EvacuationSite $site)
    {
        $site->update(['status' => $site->status === 'Tersedia' ? 'Penuh' : 'Tersedia']);
        return back()->with('success', 'Status posko pengungsian diperbarui.');
    }

    public function destroyEvacuation(EvacuationSite $site)
    {
        $site->delete();
        return back()->with('success', 'Posko pengungsian berhasil dihapus.');
    }

    private function geocodeAddress(string $address): ?array
    {
        try {
                $res = Http::withoutVerifying()->timeout(6)
                ->withHeaders(['User-Agent' => 'NorthernmostDisaster/1.0'])
                ->get('https://nominatim.openstreetmap.org/search', [ 
                    'q' => $address,
                    'format' => 'json',
                    'countrycodes' => 'id',
                    'limit' => 1,
                ]);

            if ($res->successful() && !empty($res->json()[0])) {
                return [
                    'lat' => (float) $res->json()[0]['lat'],
                    'lng' => (float) $res->json()[0]['lon'],
                ];
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    }
}