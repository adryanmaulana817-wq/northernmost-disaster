<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Northernmost Disaster - Command System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ember: #ff6b1a;
            --amber: #ff9f43;
            --ember-glow: rgba(255, 107, 26, 0.32);
        }
        body {
            background: #07080b url('/images/BG.jpg') center/cover fixed no-repeat;
            color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }
        .font-futuristic { font-family: 'Orbitron', sans-serif; letter-spacing: 0.05em; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .text-ember {
            background: linear-gradient(135deg, #ff6b1a, #ffb347);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .navbar-custom {
            background: rgba(8, 9, 12, 0.85);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 107, 26, 0.25);
        }
        .nav-link:hover { color: var(--amber) !important; }
        .hero-section {
            min-height: 90vh;
            background:
                radial-gradient(circle at 75% 35%, rgba(255, 107, 26, 0.16), transparent 55%),
                linear-gradient(90deg, rgba(7, 8, 11, 0.96) 0%, rgba(7, 8, 11, 0.78) 52%, rgba(7, 8, 11, 0.45) 100%),
                url('/images/krhtla.jpeg') center/cover no-repeat;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 107, 26, 0.28);
        }
        .badge-futuristic {
            background: rgba(255, 107, 26, 0.14);
            border: 1px solid rgba(255, 107, 26, 0.55);
            color: #ff9f43;
            letter-spacing: 0.08em;
            font-size: 11px;
        }
        .btn-ember {
            background: linear-gradient(135deg, #ff6b1a, #ff9f43);
            color: #090a0d;
            border: none;
            font-weight: 700;
            box-shadow: 0 0 22px rgba(255, 107, 26, 0.42);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-ember:hover {
            color: #090a0d;
            transform: translateY(-2px);
            box-shadow: 0 0 32px rgba(255, 159, 67, 0.65);
        }
        .btn-outline-ember {
            border: 1px solid rgba(255, 159, 67, 0.55);
            color: #ffb347;
            background: rgba(255, 107, 26, 0.06);
        }
        .btn-outline-ember:hover {
            background: rgba(255, 107, 26, 0.18);
            color: #ffffff;
            border-color: var(--amber);
        }
        .card-futuristic {
            background: linear-gradient(160deg, rgba(19, 22, 29, 0.92), rgba(10, 12, 16, 0.96));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 107, 26, 0.22);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.5);
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }
        .card-futuristic:hover {
            border-color: rgba(255, 159, 67, 0.65);
            box-shadow: 0 0 28px rgba(255, 107, 26, 0.18);
            transform: translateY(-3px);
        }
        .step-num {
            font-family: 'Orbitron', sans-serif;
            font-size: 12px;
            color: var(--amber);
            letter-spacing: 0.12em;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top px-3 py-2">
    <div class="container">
        <a class="navbar-brand font-futuristic fw-bold text-ember fs-6" href="/">NORTHERNMOST DISASTER</a>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-2 small fw-medium">
                <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/dashboard">Peta Bencana</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur Sistem</a></li>
                <li class="nav-item"><a class="nav-link" href="#cloud">Arsitektur Cloud</a></li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    <a href="/dashboard" class="btn btn-ember btn-sm px-3 rounded-pill">Buka Command Center</a>
                @else
                    <a href="/login" class="btn btn-outline-ember btn-sm px-3 rounded-pill">Masuk</a>
                    <a href="/register" class="btn btn-ember btn-sm px-3 rounded-pill">Daftar Pelapor</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="beranda" class="hero-section py-5">
    <div class="container">
        <div class="col-lg-7">
            <span class="badge badge-futuristic rounded-pill px-3 py-2 mb-3 font-futuristic">
                LIVE TELEMETRY • BMKG &amp; INARISK BNPB
            </span>
            <h1 class="display-4 font-display fw-bold text-white mb-3" style="line-height: 1.15;">
                Pantau Risiko, <span class="text-ember">Laporkan Bencana</span>, Selamatkan Lebih Cepat.
            </h1>
            <p class="lead text-light opacity-75 mb-4" style="font-size: 1.05rem;">
                Sistem informasi dan pelaporan kebencanaan real-time berbasis Cloud Computing—menggabungkan laporan warga, data gempa BMKG, peta zona bahaya BNPB, serta ketersediaan posko pengungsian.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="/dashboard" class="btn btn-ember btn-lg px-4 rounded-pill">Pantau Peta Langsung</a>
                <a href="{{ auth()->check() ? '/dashboard' : '/login' }}" class="btn btn-outline-ember btn-lg px-4 rounded-pill">Kirim Laporan</a>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Live -->
<section class="py-5">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-md-3 col-6">
                <div class="card-futuristic p-4 h-100">
                    <div class="fs-2 font-futuristic fw-bold text-ember">{{ $totalReports }}</div>
                    <small class="text-secondary">Kejadian Tercatat</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-futuristic p-4 h-100">
                    <div class="fs-2 font-futuristic fw-bold text-ember">{{ $totalCasualties }}</div>
                    <small class="text-secondary">Korban / Terdampak</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-futuristic p-4 h-100">
                    <div class="fs-2 font-futuristic fw-bold text-ember">{{ $totalEvacuations }}</div>
                    <small class="text-secondary">Posko Pengungsian Aktif</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-futuristic p-4 h-100">
                    <div class="fs-2 font-futuristic fw-bold text-ember">M {{ $bmkgLatest['Magnitude'] ?? '-' }}</div>
                    <small class="text-secondary">Gempa Terbaru BMKG</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur & Alur 3 Langkah -->
<section id="fitur" class="py-4">
    <div class="container">
        <div class="text-center mb-4">
            <span class="step-num d-block mb-1">OPERATIONAL WORKFLOW</span>
            <h2 class="font-display fw-bold text-white">Alur Kerja &amp; Fitur Utama</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-futuristic p-4 h-100">
                    <span class="step-num d-block mb-2">01 / PELAPORAN</span>
                    <h5 class="font-display fw-bold text-white">Lapor Kejadian &amp; Foto</h5>
                    <p class="text-secondary small mb-0">Kirim laporan banjir, gempa, longsor, atau kebakaran beserta jumlah korban, kerusakan, dan foto bukti yang tersimpan aman di Cloud Storage.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-futuristic p-4 h-100">
                    <span class="step-num d-block mb-2">02 / GEOLOKASI</span>
                    <h5 class="font-display fw-bold text-white">Peta BMKG &amp; InaRISK BNPB</h5>
                    <p class="text-secondary small mb-0">Titik kejadian terbentuk otomatis berdasarkan alamat, dipadukan dengan gempa terkini BMKG serta lapisan zona bahaya resmi InaRISK BNPB.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-futuristic p-4 h-100">
                    <span class="step-num d-block mb-2">03 / EVAKUASI</span>
                    <h5 class="font-display fw-bold text-white">Cek Posko Pengungsian</h5>
                    <p class="text-secondary small mb-0">Klik titik bencana di peta untuk melihat detail dampak serta memunculkan lokasi posko pengungsian dan status kapasitas yang dikelola Admin.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Arsitektur Cloud -->
<section id="cloud" class="py-5">
    <div class="container">
        <div class="card-futuristic p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="step-num d-block mb-2">CLOUD COMPUTING ARCHITECTURE</span>
                    <h3 class="font-display fw-bold text-white">Terdistribusi di Infrastruktur Cloud</h3>
                    <p class="text-secondary small mb-0">Seluruh basis data, penyimpanan foto, otentikasi RBAC, dan aplikasi berjalan di cloud tanpa ketergantungan penyimpanan lokal.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-black bg-opacity-50">
                                <strong class="text-ember font-display d-block mb-1">Supabase PostgreSQL &amp; Storage</strong>
                                <span class="text-secondary">Basis data relasional cloud, kebijakan akses, dan bucket penyimpanan foto bencana.</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-black bg-opacity-50">
                                <strong class="text-ember font-display d-block mb-1">Docker Container &amp; Railway</strong>
                                <span class="text-secondary">Virtualisasi aplikasi Laravel PHP 8.2 agar dapat diakses publik melalui HTTPS.</span>
                            </div>
                        </div>
                        <div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-semibold text-warning">Diagram Alur &amp; Arsitektur Cloud</span>
        <div class="d-flex gap-1">
            <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2" onclick="zoomDiagram(0.2)">+</button>
            <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2" onclick="zoomDiagram(-0.2)">-</button>
            <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" onclick="resetDiagram()">Reset</button>
        </div>
    </div>

    <div id="archViewport" style="position:relative; height:360px; overflow:hidden; border-radius:12px; border:1px solid rgba(255,107,26,0.3); background:rgba(8,10,14,0.85); cursor:grab; touch-action:none;">
        <img id="archImg" src="/images/arsitektur.png" alt="Arsitektur Cloud Northernmost Disaster"
             draggable="false"
             style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%) scale(1); transform-origin:center; max-width:none; width:92%; user-select:none;">
    </div>
    <small class="text-secondary d-block mt-1" style="font-size:11px;">
        Geser gambar untuk melihat detail • 
    </small>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-4 text-center text-secondary small border-top border-secondary border-opacity-25">
    <span class="font-futuristic text-ember">NORTHERNMOST DISASTER</span> • Sumber Data Resmi: BMKG &amp; InaRISK BNPB
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const viewport = document.getElementById('archViewport');
    const img = document.getElementById('archImg');
    let scale = 1, posX = 0, posY = 0, isDragging = false, startX = 0, startY = 0;

    function updateTransform() {
        img.style.transform = `translate(calc(-50% + ${posX}px), calc(-50% + ${posY}px)) scale(${scale})`;
    }

    function zoomDiagram(delta) {
        scale = Math.min(Math.max(0.6, scale + delta), 3);
        updateTransform();
    }

    function resetDiagram() {
        scale = 1; posX = 0; posY = 0;
        updateTransform();
    }

    viewport.addEventListener('wheel', (e) => {
        e.preventDefault();
        zoomDiagram(e.deltaY < 0 ? 0.12 : -0.12);
    }, { passive: false });

    viewport.addEventListener('pointerdown', (e) => {
        isDragging = true;
        startX = e.clientX - posX;
        startY = e.clientY - posY;
        viewport.style.cursor = 'grabbing';
        viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        posX = e.clientX - startX;
        posY = e.clientY - startY;
        updateTransform();
    });

    viewport.addEventListener('pointerup', () => {
        isDragging = false;
        viewport.style.cursor = 'grab';
    });
</script>
</body>
</html>