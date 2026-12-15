<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Northernmost Disaster - Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body, html {
            height: 100%; margin: 0; overflow-x: hidden;
            background: #07080b url('/images/BG.jpg') center/cover fixed no-repeat;
            color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-futuristic { font-family: 'Orbitron', sans-serif; letter-spacing: 0.05em; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .text-ember { background: linear-gradient(135deg, #ff6b1a, #ffb347); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .topbar {
            height: 60px; z-index: 1030;
            background: rgba(8, 9, 12, 0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 107, 26, 0.28);
        }
        .filter-select { width: 165px; }
        .btn-ember {
            background: linear-gradient(135deg, #ff6b1a, #ff9f43);
            color: #090a0d; border: none; font-weight: 700;
            box-shadow: 0 0 16px rgba(255, 107, 26, 0.35);
        }
        .btn-ember:hover { color: #090a0d; box-shadow: 0 0 24px rgba(255, 159, 67, 0.6); }
        #map-wrapper { position: relative; height: calc(100vh - 60px); width: 100%; }
        #map { height: 100%; width: 100%; z-index: 1; }
        .search-box { position: absolute; top: 14px; left: 50%; transform: translateX(-50%); z-index: 650; width: 320px; max-width: 88%; }
        .floating-left {
            position: absolute; top: 14px; left: 14px; width: 330px;
            max-height: calc(100% - 28px); overflow-y: auto; z-index: 800;
            scrollbar-width: none; -ms-overflow-style: none;
        }
        .floating-right {
            position: absolute; top: 14px; right: 14px; width: 370px;
            max-height: calc(100% - 28px); overflow-y: auto; z-index: 800;
            scrollbar-width: none; -ms-overflow-style: none;
        }
        .floating-left::-webkit-scrollbar,
        .floating-right::-webkit-scrollbar {
            width: 0;
            background: transparent;
        }
        .glass-card {
            background: rgba(12, 15, 22, 0.68);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            border: 1px solid rgba(255, 107, 26, 0.35);
            color: #f1f5f9;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
        }
        .item-dark {
            background: rgba(20, 24, 33, 0.58);
            border: 1px solid rgba(255, 107, 26, 0.22) !important;
            color: #e2e8f0;
        }
        .stat-box { background: rgba(22, 26, 34, 0.9); border: 1px solid rgba(255, 107, 26, 0.22); }
        .form-control, .form-select { background-color: #12151c !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        .form-control:focus, .form-select:focus { border-color: #ff9f43 !important; box-shadow: 0 0 0 0.2rem rgba(255, 107, 26, 0.22) !important; }
        .modal-content {
            background: linear-gradient(160deg, rgba(15, 18, 24, 0.96), rgba(9, 11, 15, 0.98)), url('/images/BG.jpg') center/cover;
            border: 1px solid rgba(255, 107, 26, 0.38);
            color: #f1f5f9;
        }
        .modal-backdrop { z-index: 2040 !important; }
        .modal { z-index: 2055 !important; }
        .toast-popup {
            position: fixed; top: 74px; left: 50%; transform: translateX(-50%); z-index: 3000;
            background: linear-gradient(135deg, #ff6b1a, #ff9f43); color: #090a0d;
            animation: slideFadeIn 0.3s ease-out;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .toast-popup.hide { opacity: 0; transform: translate(-50%, -14px); }
        @keyframes slideFadeIn {
            from { opacity: 0; transform: translate(-50%, -14px); }
            to { opacity: 1; transform: translate(-50%, 0); }
        }
        @media (max-width: 992px) {
            .topbar { height: auto; padding: 10px 12px !important; flex-wrap: wrap; gap: 8px; }
            .topbar-brand-row { width: 100%; justify-content: space-between; gap: 8px !important; }
            .topbar .font-futuristic { font-size: 13px; min-width: 0; overflow: hidden; text-overflow: ellipsis; }
            .filter-select { width: 130px !important; max-width: 44vw; font-size: 0.78rem !important; padding: 4px 8px !important; }
            #map-wrapper { height: auto; padding-bottom: 16px; }
            #map { height: 360px; }
            .search-box { top: 10px; width: 92%; }
            .floating-left, .floating-right {
                position: static; width: 100%; max-height: none;
                padding: 12px 12px 0 12px !important;
            }
        }
        .feed-arrow {
            display: inline-block;
            transition: transform 0.25s ease;
        }
        [aria-expanded="false"] .feed-arrow {
            transform: rotate(-90deg);
        }
    </style>
</head>
<body>

<!-- Top Navigation Bar -->
<nav class="topbar px-3 d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3 topbar-brand-row">
        <a href="/" class="fw-bold font-futuristic text-ember text-decoration-none text-nowrap">NORTHERNMOST DISASTER</a>
        <form method="GET" action="/dashboard" class="d-flex align-items-center m-0 flex-shrink-0">
            <select name="type" onchange="this.form.submit()" class="form-select form-select-sm filter-select">
                @foreach(['Semua', 'Banjir', 'Gempa Bumi', 'Tanah Longsor', 'Kebakaran', 'Gunung Meletus', 'Cuaca Ekstrem'] as $t)
                    <option value="{{ $t }}" {{ $selectedType === $t ? 'selected' : '' }}>{{ $t === 'Semua' ? 'Semua Bencana' : $t }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="d-flex align-items-center gap-2 text-nowrap">
        @auth
            <button type="button" class="btn btn-ember btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#reportModal">+ Lapor Bencana</button>
            @if(auth()->user()->role === 'admin')
                <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#evacModal">+ Tambah Posko</button>
            @endif
            <span class="badge bg-dark border border-warning border-opacity-50 text-warning py-2 px-2 d-none d-sm-inline">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
            <form method="POST" action="/logout" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm rounded-pill">Logout</button>
            </form>
        @else
            <a href="/login" class="btn btn-ember btn-sm rounded-pill px-3">Login / Lapor Bencana</a>
        @endauth
    </div>
</nav>

@if(session('success'))
    <div id="toastAlert" class="toast-popup shadow-lg fw-bold px-4 py-2 rounded-pill">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            const el = document.getElementById('toastAlert');
            if (el) {
                el.classList.add('hide');
                setTimeout(() => el.remove(), 400);
            }
        }, 2000);
    </script>
@endif

@if($selectedType !== 'Semua' && $reports->isEmpty() && !($selectedType === 'Gempa Bumi' && $bmkgLatest))
    <div id="toastEmptyAlert" class="toast-popup shadow-lg fw-bold px-4 py-2 rounded-pill">
        Bencana Tidak Ada
    </div>
    <script>
        setTimeout(() => {
            const el = document.getElementById('toastEmptyAlert');
            if (el) {
                el.classList.add('hide');
                setTimeout(() => el.remove(), 400);
            }
        }, 2000);
    </script>
@endif

<div id="map-wrapper">
    <div id="map"></div>

    <!-- Kotak Pencarian Lokasi -->
    <div class="search-box">
        <div class="input-group shadow-sm">
            <input type="text" id="searchLoc" class="form-control form-control-sm" placeholder="Cari lokasi (contoh: Aceh Barat, Langsa)...">
            <button class="btn btn-ember btn-sm" type="button" onclick="searchLocation()">Cari</button>
        </div>
    </div>

    <!-- PANEL KIRI: Info Resmi BMKG + Dampak & MapReduce -->
    <div class="floating-left d-flex flex-column gap-2 p-1">
        @if($bmkgLatest)
        <div id="bmkgCarousel" class="carousel slide glass-card p-3 border-start border-4 border-warning" data-bs-ride="false" data-bs-touch="true">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge font-futuristic" style="background: rgba(255,107,26,0.2); color:#ff9f43; border:1px solid #ff6b1a;">INFO RESMI BMKG</span>
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-sm btn-outline-warning py-0 px-2" type="button" data-bs-target="#bmkgCarousel" data-bs-slide="prev" title="Geser Kiri">&lsaquo;</button>
                    <button class="btn btn-sm btn-outline-warning py-0 px-2" type="button" data-bs-target="#bmkgCarousel" data-bs-slide="next" title="Geser Kanan">&rsaquo;</button>
                </div>
            </div>

            <div class="carousel-inner">
                <!-- SLIDE 1: GEMPA TERKINI -->
                <div class="carousel-item active">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-warning fw-bold">Gempa Terkini</small>
                        <small class="text-secondary">{{ $bmkgLatest['Jam'] }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-3 my-2">
                        <div class="btn-ember rounded-3 px-3 py-2 text-center font-futuristic fs-4">{{ $bmkgLatest['Magnitude'] }}</div>
                        <div class="small">
                            <div class="fw-bold text-white font-display">{{ $bmkgLatest['Wilayah'] }}</div>
                            <div class="text-secondary">Kedalaman: {{ $bmkgLatest['Kedalaman'] }} • {{ $bmkgLatest['Tanggal'] }}</div>
                        </div>
                    </div>
                    <small class="text-warning fw-semibold d-block">{{ $bmkgLatest['Potensi'] }}</small>
                </div>

                <!-- SLIDE 2: PERINGATAN DINI CUACA -->
                <div class="carousel-item">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-info fw-bold">Peringatan Dini Cuaca (Nowcast)</small>
                        <small class="text-secondary">{{ count($bmkgWeatherAlerts ?? []) }} Aktif</small>
                    </div>
                    <div style="max-height: 155px; overflow-y: auto;">
                        @forelse($bmkgWeatherAlerts ?? [] as $alert)
                            <div class="item-dark rounded p-2 mb-2">
                                <div class="fw-bold text-warning" style="font-size: 12px;">{{ $alert['title'] }}</div>
                                <small class="text-light d-block mt-1" style="font-size: 11px; line-height: 1.35;">
                                    {{ \Illuminate\Support\Str::limit($alert['description'], 135) }}
                                </small>
                            </div>
                        @empty
                            <small class="text-secondary d-block py-2">Tidak ada peringatan dini cuaca ekstrem aktif saat ini.</small>
                        @endforelse
                    </div>
                    <small class="text-secondary d-block mt-1" style="font-size: 10px;">Sumber: BMKG (Nowcasting)</small>
                </div>
            </div>
        </div>
        @endif

        <div class="glass-card p-3">
            <h6 class="fw-bold mb-2 font-display text-ember">Dampak &amp; Rekap (MapReduce)</h6>
            <div class="row g-2 text-center mb-2">
                <div class="col-6">
                    <div class="stat-box rounded-3 p-2">
                        <div class="fs-5 font-futuristic fw-bold text-ember">{{ $totalCasualties }}</div>
                        <small class="text-secondary" style="font-size: 11px;">Korban / Terdampak</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-box rounded-3 p-2">
                        <div class="fs-5 font-futuristic fw-bold text-ember">{{ $reports->count() }}</div>
                        <small class="text-secondary" style="font-size: 11px;">Total Kejadian</small>
                    </div>
                </div>
            </div>
            @foreach($mapReduceSummary as $jenis => $total)
                <div class="d-flex justify-content-between small border-bottom border-secondary border-opacity-25 py-1">
                    <span>{{ $jenis }}</span>
                    <span class="badge bg-warning text-dark font-futuristic">{{ $total }}</span>
                </div>
            @endforeach
            <small class="text-secondary d-block mt-2" style="font-size: 11px;">Sumber: BMKG, InaRISK BNPB &amp; Laporan Warga</small>
        </div>
    </div>

    <!-- PANEL KANAN: Info Posko + Riwayat & Live Feed -->
    <div class="floating-right p-1 d-flex flex-column gap-2">
        <div id="evacInfoPanel" class="glass-card p-3 d-none border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 font-display text-success">Lokasi Posko Pengungsian ({{ $evacuationSites->count() }})</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" aria-label="Tutup" onclick="closeEvacuations()"></button>
            </div>
            @foreach($evacuationSites as $site)
            <div class="item-dark rounded p-2 mb-2 evac-item" data-lat="{{ $site->latitude }}" data-lng="{{ $site->longitude }}">
                <div class="d-flex justify-content-between align-items-start">
                    <strong class="small text-white" style="cursor:pointer;" onclick="focusMap({{ $site->latitude }}, {{ $site->longitude }})">{{ $site->name }}</strong>
                    <span class="badge {{ $site->status === 'Tersedia' ? 'bg-success' : 'bg-danger' }}">{{ $site->status }}</span>
                </div>
                <small class="text-secondary d-block">{{ $site->address }} (Kapasitas: {{ $site->capacity }}) <span class="evac-dist text-warning fw-semibold"></span></small>
                @auth
                    @if(auth()->user()->role === 'admin')
                    <div class="d-flex gap-1 mt-1">
                        <form method="POST" action="/evacuations/{{ $site->id }}/toggle" class="m-0">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline-warning btn-sm py-0" style="font-size: 11px;">Ubah Status Posko</button>
                        </form>
                        <form method="POST" action="/evacuations/{{ $site->id }}" class="m-0" onsubmit="return confirm('Hapus posko ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm py-0" style="font-size: 11px;">Hapus Posko</button>
                        </form>
                    </div>
                    @endif
                @endauth
            </div>
            @endforeach
            <p id="noEvacMsg" class="text-secondary small d-none mb-0">Belum ada posko pengungsian terdaftar dalam radius 100 km dari lokasi ini.</p>
        </div>

        <div class="glass-card p-3">
            <div class="d-flex justify-content-between align-items-center"
                 role="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#liveFeedBody"
                 aria-expanded="true"
                 aria-controls="liveFeedBody"
                 style="cursor: pointer;">
                <h6 class="fw-bold mb-0 font-display text-ember">Riwayat &amp; Live Feed ({{ $reports->count() }})</h6>
                <span class="badge bg-dark border border-warning border-opacity-50 text-warning px-2 py-1">
                    <span class="feed-arrow">&#9662;</span>
                </span>
            </div>

            <div id="liveFeedBody" class="collapse show">
                <div class="mt-3">
                    @forelse($reports as $r)
                    <div class="item-dark rounded p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <strong class="small text-white" style="cursor:pointer;" onclick="focusReport({{ $r->latitude ?? 4.14 }}, {{ $r->longitude ?? 96.13 }})">{{ $r->title }}</strong>
                            <span class="badge bg-warning text-dark">{{ $r->status }}</span>
                        </div>
                        <small class="text-secondary d-block">{{ $r->disaster_type }} • Dampak: <b class="text-warning">{{ $r->severity }}</b> • {{ $r->location }}</small>
                        <small class="text-secondary d-block">
                            Tanggal: {{ $r->incident_date ? \Carbon\Carbon::parse($r->incident_date)->format('d M Y') : $r->created_at->format('d M Y') }}
                        </small>
                        <small class="d-block mt-1">Korban: <b>{{ $r->casualties ?? 0 }}</b> | Kerusakan: <b>{{ $r->damage_info ?? '-' }}</b></small>
                        @if($r->photo_url)
                            <img src="{{ $r->photo_url }}" class="img-fluid rounded mt-1" style="max-height: 110px; width:100%; object-fit:cover;">
                        @endif

                        @auth
                            @if(auth()->user()->role === 'admin')
                            <div class="d-flex gap-1 mt-2 pt-1 border-top border-secondary border-opacity-25">
                                <form method="POST" action="/reports/{{ $r->id }}/status" class="d-flex gap-1 flex-grow-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm py-0">
                                        <option {{ $r->status=='Menunggu'?'selected':'' }}>Menunggu</option>
                                        <option {{ $r->status=='Ditangani'?'selected':'' }}>Ditangani</option>
                                        <option {{ $r->status=='Selesai'?'selected':'' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-warning py-0">Simpan</button>
                                </form>
                                <form method="POST" action="/reports/{{ $r->id }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0">Hapus</button>
                                </form>
                            </div>
                            @endif
                        @endauth
                    </div>
                    @empty
                    <p class="text-secondary small mb-0">Belum ada riwayat kejadian untuk filter ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL-MODAL DI LUAR #map-wrapper -->
@auth
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/reports" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header border-secondary">
                <h6 class="modal-title fw-bold font-display text-ember">Kirim Laporan Bencana Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small">Judul Kejadian</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small">Jenis Bencana</label>
                     <select name="disaster_type" class="form-select form-select-sm">
                        <option>Banjir</option>
                        <option>Gempa Bumi</option>
                        <option>Tanah Longsor</option>
                        <option>Kebakaran</option>
                        <option>Gunung Meletus</option>
                        <option>Cuaca Ekstrem</option>
                    </select>
                    </div>
                    <div class="col-6"><label class="form-label small">Tingkat Dampak</label>
                        <select name="severity" class="form-select form-select-sm"><option>Ringan</option><option>Sedang</option><option>Darurat</option></select>
                    </div>
                </div>
                <div class="mb-2"><label class="form-label small">Lokasi / Daerah</label><input type="text" name="location" class="form-control form-control-sm" required placeholder="Contoh: Kota Langsa, Aceh"></div>
                <div class="mb-2">
                    <label class="form-label small">Tanggal Kejadian</label>
                    <input type="date" name="incident_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small">Latitude (Opsional)</label><input type="text" name="latitude" id="latInput" class="form-control form-control-sm" placeholder="Otomatis dari alamat"></div>
                    <div class="col-6"><label class="form-label small">Longitude (Opsional)</label><input type="text" name="longitude" id="lngInput" class="form-control form-control-sm" placeholder="Otomatis dari alamat"></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-5"><label class="form-label small">Jumlah Korban</label><input type="number" name="casualties" class="form-control form-control-sm" value="0" min="0"></div>
                    <div class="col-7"><label class="form-label small">Info Kerusakan</label><input type="text" name="damage_info" class="form-control form-control-sm" placeholder="Contoh: 12 rumah terendam"></div>
                </div>
                <div class="mb-2"><label class="form-label small">Deskripsi</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
                <div class="mb-1"><label class="form-label small">Foto Bukti (Supabase Storage)</label><input type="file" name="photo" class="form-control form-control-sm" accept="image/*"></div>
                <small class="text-secondary d-block mt-1">Kosongkan koordinat agar terisi otomatis dari alamat, atau klik peta terlebih dahulu.</small>
            </div>
            <div class="modal-footer border-secondary">
                <button type="submit" class="btn btn-ember btn-sm w-100 rounded-pill">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<div class="modal fade" id="evacModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/evacuations" class="modal-content">
            @csrf
            <div class="modal-header border-secondary">
                <h6 class="modal-title fw-bold font-display text-ember">Tambah Lokasi Posko Pengungsian (Admin)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small">Nama Posko</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small">Alamat Lengkap</label><input type="text" name="address" class="form-control form-control-sm" required placeholder="Contoh: Meulaboh, Aceh Barat"></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small">Latitude (Opsional)</label><input type="text" name="latitude" id="evacLat" class="form-control form-control-sm" placeholder="Otomatis dari alamat"></div>
                    <div class="col-6"><label class="form-label small">Longitude (Opsional)</label><input type="text" name="longitude" id="evacLng" class="form-control form-control-sm" placeholder="Otomatis dari alamat"></div>
                </div>
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small">Kapasitas (Orang)</label><input type="number" name="capacity" class="form-control form-control-sm" value="100" min="1" required></div>
                    <div class="col-6"><label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm"><option>Tersedia</option><option>Penuh</option></select>
                    </div>
                </div>
                <small class="text-secondary d-block mt-2">Kosongkan koordinat agar terisi otomatis dari alamat, atau klik peta terlebih dahulu.</small>
            </div>
            <div class="modal-footer border-secondary">
                <button type="submit" class="btn btn-ember btn-sm w-100 rounded-pill">Simpan Posko Pengungsian</button>
            </div>
        </form>
    </div>
</div>
@endif
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/esri-leaflet@3.0.12/dist/esri-leaflet.js"></script>
<script>
    @php
        $latest = $reports->first();
        $bmkgCoords = (!empty($bmkgLatest['Coordinates'])) ? explode(',', $bmkgLatest['Coordinates']) : null;

        if ($selectedType === 'Gempa Bumi' && $bmkgCoords && count($bmkgCoords) === 2) {
            $initLat = trim($bmkgCoords[0]);
            $initLng = trim($bmkgCoords[1]);
            $initZoom = 8;
        } else {
            $initLat = $latest->latitude ?? ($bmkgCoords[0] ?? 4.14);
            $initLng = $latest->longitude ?? ($bmkgCoords[1] ?? 96.13);
            $initZoom = 10;
        }
    @endphp
    const map = L.map('map', { zoomControl: false }).setView([
        {{ $initLat }},
        {{ $initLng }}
    ], {{ $initZoom }});
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles © Esri', maxZoom: 19
    }).addTo(map);

    L.esri.imageMapLayer({
        url: 'https://gis.bnpb.go.id/server/rest/services/inarisk/layer_bahaya_multi/ImageServer',
        opacity: 0.35
    }).addTo(map);

    setTimeout(() => map.invalidateSize(), 300);

    // Layer Posko Pengungsian (tersembunyi di awal)
    const evacuationLayer = L.layerGroup();
    @foreach($evacuationSites as $site)
        L.circleMarker([{{ $site->latitude }}, {{ $site->longitude }}], {
            radius: 9, fillColor: "{{ $site->status === 'Tersedia' ? '#16a34a' : '#dc2626' }}",
            color: '#fff', weight: 2, fillOpacity: 0.95
        }).bindPopup(`<div style="color:#0f172a;"><b>Posko: ${@json($site->name)}</b><br>Alamat: ${@json($site->address)}<br>Status: <b>${@json($site->status)}</b> | Kapasitas: {{ $site->capacity }}</div>`)
          .addTo(evacuationLayer);
    @endforeach

    function calcDistanceKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLon/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function showEvacuations(lat, lng) {
        if (!map.hasLayer(evacuationLayer)) evacuationLayer.addTo(map);
        const panel = document.getElementById('evacInfoPanel');
        panel.classList.remove('d-none');

        let visibleCount = 0;
        document.querySelectorAll('.evac-item').forEach(el => {
            const dist = calcDistanceKm(lat, lng, parseFloat(el.dataset.lat), parseFloat(el.dataset.lng));
            if (dist <= 100) {
                el.classList.remove('d-none');
                el.querySelector('.evac-dist').textContent = `• ${dist.toFixed(1)} km`;
                visibleCount++;
            } else {
                el.classList.add('d-none');
            }
        });

        document.getElementById('noEvacMsg').classList.toggle('d-none', visibleCount > 0);
        map.setView([lat, lng], 11);
        if (window.innerWidth <= 992) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    function closeEvacuations() {
        if (map.hasLayer(evacuationLayer)) map.removeLayer(evacuationLayer);
        document.getElementById('evacInfoPanel').classList.add('d-none');
    }

    // Titik Lokasi Bencana Warga
    function getDisasterIcon(type) {
        const styles = {
            'Banjir':         { icon: '🌊', bg: '#0284c7' },
            'Gempa Bumi':     { icon: '🌋', bg: '#dc2626' },
            'Tanah Longsor':  { icon: '⛰️', bg: '#b45309' },
            'Kebakaran':      { icon: '🔥', bg: '#ff6b1a' },
            'Gunung Meletus': { icon: '🌋', bg: '#991b1b' },
            'Cuaca Ekstrem':  { icon: '⛈️', bg: '#6d28d9' }
        };
        const s = styles[type] || { icon: '⚠️', bg: '#ff6b1a' };
        return L.divIcon({
            className: '',
            html: `<div style="width:34px;height:34px;border-radius:50%;background:${s.bg};border:2.5px solid #fff;box-shadow:0 0 12px ${s.bg};display:flex;align-items:center;justify-content:center;font-size:16px;">${s.icon}</div>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -16]
        });
    }

    // Titik Lokasi Bencana Warga (Ikon sesuai jenis bencana)
    @foreach($reports as $r)
        @if($r->latitude && $r->longitude)
        L.marker([{{ $r->latitude }}, {{ $r->longitude }}], {
            icon: getDisasterIcon(@json($r->disaster_type))
        }).addTo(map).bindPopup(
            `<div style="min-width:210px; color:#0f172a;">
                <b>${@json($r->title)}</b><br>
                <small>${@json($r->disaster_type)} • Dampak: <b>${@json($r->severity)}</b></small><br>
                <small>Lokasi: ${@json($r->location)}</small><br>
                <small>Korban: <b>{{ $r->casualties ?? 0 }}</b> | Kerusakan: ${@json($r->damage_info ?? '-')}</small><br>
                <small>Status: <b>${@json($r->status)}</b></small><br>
                <small>Tanggal: {{ $r->incident_date ? \Carbon\Carbon::parse($r->incident_date)->format('d M Y') : $r->created_at->format('d M Y') }}</small><br>
                @if($r->photo_url)
                    <img src="{{ $r->photo_url }}" style="width:100%;max-height:90px;object-fit:cover;border-radius:6px;margin-top:6px;">
                @endif
                <button onclick="showEvacuations({{ $r->latitude }}, {{ $r->longitude }})" class="btn btn-success btn-sm w-100 mt-2 py-1">
                    Lihat Posko Pengungsian
                </button>
            </div>`
        );
        @endif
    @endforeach

    // Marker Gempa Terbaru BMKG
    @if($bmkgLatest && !empty($bmkgLatest['Coordinates']))
        const coords = "{{ $bmkgLatest['Coordinates'] }}".split(',');
        const bmkgMarker = L.circleMarker([parseFloat(coords[0]), parseFloat(coords[1])], {
            radius: 11, fillColor: '#eab308', color: '#991b1b', weight: 3, fillOpacity: 0.9
        }).addTo(map).bindPopup(`<div style="color:#0f172a;"><b>Gempa BMKG M {{ $bmkgLatest['Magnitude'] }}</b><br>${@json($bmkgLatest['Wilayah'])}</div>`);

        @if($selectedType === 'Gempa Bumi')
            bmkgMarker.openPopup();
        @endif
    @endif

    map.on('click', function(e) {
        const lat = e.latlng.lat.toFixed(4);
        const lng = e.latlng.lng.toFixed(4);
        if (document.getElementById('latInput')) {
            document.getElementById('latInput').value = lat;
            document.getElementById('lngInput').value = lng;
        }
        if (document.getElementById('evacLat')) {
            document.getElementById('evacLat').value = lat;
            document.getElementById('evacLng').value = lng;
        }
    });

    function focusMap(lat, lng) {
        if (!map.hasLayer(evacuationLayer)) evacuationLayer.addTo(map);
        map.setView([lat, lng], 13);
    }

    function focusReport(lat, lng) { map.setView([lat, lng], 13); }

    async function searchLocation() {
        const q = document.getElementById('searchLoc').value.trim();
        if (!q) return;
        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (data.length > 0) map.setView([parseFloat(data[0].lat), parseFloat(data[0].lon)], 11);
        else alert('Lokasi tidak ditemukan.');
    }
</script>
</body>
</html>