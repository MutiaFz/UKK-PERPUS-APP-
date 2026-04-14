<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Perpustakaan Digital SMK Hebat - Akses ribuan buku digital dengan gaya.">
    <title>Perpustakaan Digital - SMK Hebat</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            /* Palette Hearts2Hearts */
            --h2h-blue-light: #CDE4F8; /* Biru muda background */
            --h2h-blue-check: #A8CEF3; /* Biru kotak-kotak */
            --h2h-navy: #1B2F58;       /* Navy seragam sekolah */
            --h2h-pink: #FF85A1;       /* Pink sticker accent */
            --h2h-silver: #F8F9FA;     /* Silver/White */
            --h2h-shadow: rgba(27, 47, 88, 0.15);
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--h2h-navy);
            overflow-x: hidden;
            /* Pola Gingham / Kotak-kotak biru ala background foto */
            background-color: var(--h2h-blue-light);
            background-image: 
                linear-gradient(90deg, rgba(255,255,255,.5) 50%, transparent 50%),
                linear-gradient(rgba(255,255,255,.5) 50%, transparent 50%);
            background-size: 50px 50px;
        }

        /* Navbar dengan efek Glassmorphism */
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--h2h-navy);
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--h2h-navy) !important;
            letter-spacing: -1px;
        }

        .nav-link {
            font-weight: 600;
            color: var(--h2h-navy) !important;
            margin: 0 10px;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-link:hover {
            color: var(--h2h-pink) !important;
        }
        

        /* Hero Section */
        .hero-section {
            padding: 140px 0 80px;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        /* Frame Foto ala Polaroid/Sticker */
        .hero-card {
            background: white;
            padding: 15px;
            padding-bottom: 40px;
            border: 1px solid #ddd;
            box-shadow: 10px 10px 0px rgba(0,0,0,0.1);
            transform: rotate(-2deg);
            transition: transform 0.3s;
            max-width: 370px;
            margin: 0 auto;
        }

        .hero-card:hover {
            transform: rotate(0deg) scale(1.02);
            z-index: 2;
        }

        .hero-card img {
            width: 100%;
            border: 1px solid #eee;
        }

        /* Typography Styling */
        h1.display-3 {
            font-weight: 800;
            text-transform: uppercase;
            text-shadow: 2px 2px 0px white, 4px 4px 0px var(--h2h-navy);
            color: var(--h2h-pink);
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .highlight-text {
            background: var(--h2h-navy);
            color: white;
            padding: 2px 10px;
            transform: skew(-5deg);
            display: inline-block;
        }

        /* Buttons ala Sticker */
        .btn-custom-primary {
            background-color: var(--h2h-navy);
            color: white;
            border: 2px solid var(--h2h-navy);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 4px 4px 0px var(--h2h-pink);
            transition: all 0.2s;
        }

        .btn-custom-primary:hover {
            background-color: var(--h2h-pink);
            border-color: var(--h2h-pink);
            color: white;
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px var(--h2h-navy);
        }

        .btn-custom-outline {
            background: white;
            color: var(--h2h-navy);
            border: 2px solid var(--h2h-navy);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 4px 4px 0px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }

        .btn-custom-outline:hover {
            background: var(--h2h-navy);
            color: white;
            transform: translate(2px, 2px);
            box-shadow: none;
        }

        /* Features & Section Titles */
        .section-title {
            font-family: 'Caveat', cursive; /* Font tulisan tangan */
            color: var(--h2h-navy);
            font-size: 3rem;
            position: relative;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100%;
            height: 10px;
            background: var(--h2h-pink);
            opacity: 0.5;
            position: absolute;
            bottom: 10px;
            left: 0;
            z-index: -1;
            transform: rotate(-1deg);
        }

        .feature-card {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            height: 100%;
        }

        /* Efek Tape/Selotip di atas kartu */
        .tape-effect::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 30px;
            background: rgba(255, 255, 255, 0.6);
            border-left: 1px dashed rgba(0,0,0,0.1);
            border-right: 1px dashed rgba(0,0,0,0.1);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 2;
        }

        .feature-card:hover, .book-card:hover {
            transform: translateY(-5px) rotate(1deg);
            box-shadow: 8px 8px 0px var(--h2h-blue-check);
        }

        .icon-box {
            font-size: 2.5rem;
            color: var(--h2h-pink);
            margin-bottom: 1rem;
        }

        /* Book Card Style (NEW) */
        .book-card {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 15px;
            padding: 10px;
            transition: all 0.3s ease;
            text-align: center;
        }
        .book-cover {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            margin-bottom: 15px;
        }

        /* Steps / Cara Peminjaman (NEW) */
        .step-circle {
            width: 60px;
            height: 60px;
            background: var(--h2h-navy);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 15px;
            border: 3px solid var(--h2h-pink);
        }

        /* Stats Section */
        .stats-section {
            background: var(--h2h-navy);
            color: white;
            border-top: 4px solid var(--h2h-pink);
            border-bottom: 4px solid var(--h2h-pink);
            position: relative;
        }
        
        .stats-number {
            font-weight: 800;
            font-size: 3.5rem;
            color: var(--h2h-pink);
            text-shadow: 2px 2px 0px white;
        }

        /* Footer */
        footer {
            background: white;
            color: var(--h2h-navy);
            border-top: 2px solid var(--h2h-navy);
        }

        footer h5 {
            font-weight: 800;
            color: var(--h2h-pink);
        }

        /* Sticker Decor Elements (Hiasan) */
        .sticker-decor {
            position: absolute;
            z-index: 0;
            pointer-events: none;
        }

    </style>
</head>
<body id="beranda">

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-heart-fill text-danger me-2"></i>BookS2<span class="text-primary">Hearts</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item"><a href="#beranda" class="nav-link">Beranda</a></li>
                    <li class="nav-item"><a href="#koleksi" class="nav-link">Koleksi Buku</a></li>
                    <li class="nav-item"><a href="#cara-pinjam" class="nav-link">Cara Peminjaman</a></li>
                    <li class="nav-item"><a href="#tentang" class="nav-link">Tentang</a></li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-custom-primary ms-2">Sign Up</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right">
                    <span class="badge bg-danger rounded-pill px-3 py-2 mb-3">★ NEW COLLECTION</span>
                    <h1 class="display-3">
                        READING IS <br>
                        <span class="highlight-text">COOL AGAIN</span>
                    </h1>
                    <p class="lead fw-bold mb-4" style="color: #555;">
                        Akses ribuan buku digital, novel populer, dan materi pelajaran SMK Hebat langsung dari gadgetmu!
                    </p>
                    
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-custom-primary">
                            Get Started
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-custom-outline">
                            Join Club
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2 mb-5 mb-lg-0 text-center position-relative" data-aos="zoom-in">
                    <div class="sticker-decor" style="top: -20px; right: 20px; font-size: 3rem; transform: rotate(15deg);">✨</div>
                    <div class="sticker-decor" style="bottom: 0; left: 20px; font-size: 3rem; transform: rotate(-15deg);">💙</div>
                    
                    <div class="hero-card">
                        <img src="https://i.pinimg.com/1200x/ef/d8/5b/efd85b15afa779e5d94aa7ea1b20dee6.jpg" alt="Students Reading">
                        <div class="mt-3 font-monospace text-muted">
                            Capture: "Belajar Seru Bersama" <i class="bi bi-heart-fill text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" style="position: relative;">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-down">
                <h2 class="section-title">Kenapa Harus BookS2Hearts?</h2>
                <p class="mt-2 fw-bold text-uppercase text-muted" style="letter-spacing: 2px;">Booking Mudah, Ambil Cepat!</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card tape-effect text-center">
                        <div class="icon-box"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <h4 class="fw-bold mb-3">Cek Ketersediaan</h4>
                        <p class="text-muted small">Nggak perlu muterin rak perpus! Pastikan novel atau buku paket incaranmu *ready* langsung dari HP.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card tape-effect text-center">
                        <div class="icon-box"><i class="bi bi-phone-vibrate"></i></div>
                        <h4 class="fw-bold mb-3">Booking Online</h4>
                        <p class="text-muted small">Pesan bukunya semudah update medsos. Nyampe perpus, tinggal sebut nama dan ambil di meja petugas!</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card tape-effect text-center">
                        <div class="icon-box"><i class="bi bi-stars"></i></div>
                        <h4 class="fw-bold mb-3">Pantau Pinjaman</h4>
                        <p class="text-muted small">Cek jadwal pengembalian buku sambil rebahan. Nggak ada lagi cerita kena denda gara-gara lupa tanggal!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="koleksi" class="py-5 bg-white border-top border-bottom border-2 border-dark">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-down">
                <span class="badge bg-warning text-dark border border-dark mb-2">HOT PICKS</span>
                <br>
                <h2 class="section-title">Koleksi Buku Terpopuler</h2>
            </div>

            <div class="row g-4">
                {{-- Mulai Looping Data Buku dari Database --}}
                @forelse($buku as $index => $item)
                    {{-- Logika sederhana untuk membuat delay AOS bervariasi (100, 200, 300, dst) --}}
                    @php 
                        $delay = ($index + 1) * 100; 
                    @endphp
                    
                    <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="{{ $delay }}">
                        <div class="book-card shadow-sm p-3 border rounded h-100">
                            {{-- Logika Gambar Cover --}}
                            <img src="{{ $item->cover_image ? asset('storage/' . $item->cover_image) : 'https://via.placeholder.com/400x600?text=No+Cover' }}" 
                                class="book-cover rounded mb-3 w-100" style="height: 200px; object-fit: cover;" alt="{{ $item->judul }}">

                            {{-- Logika Kategori (Badge Dinamis) --}}
                            @php
                                $namaKategori = $item->kategori->nama_kategori ?? 'Umum';
                                // Daftar warna badge yang asik dari Bootstrap
                                $warnaBadge = [
                                    'bg-primary', 
                                    'bg-danger', 
                                    'bg-success', 
                                    'bg-warning text-dark', 
                                    'bg-info text-dark', 
                                    'bg-dark'
                                ];
                                // Menghasilkan index warna yang selalu sama untuk kategori yang sama
                                $indexWarna = crc32($namaKategori) % count($warnaBadge);
                                $kelasWarna = $warnaBadge[$indexWarna];
                            @endphp

                            <span class="badge {{ $kelasWarna }} mb-2">{{ $namaKategori }}</span>
                            
                            {{-- Judul dan Penulis --}}
                            <h6 class="fw-bold mb-1 text-truncate" title="{{ $item->judul }}">{{ $item->judul }}</h6>
                            <p class="small text-muted mb-2">{{ $item->penulis ?? 'Penulis Tidak Diketahui' }}</p>

                            {{-- Logika Stok Buku (Hanya info, tanpa tombol pinjam karena ini halaman depan/landing page) --}}
                            @if($item->stok > 0)
                                <p class="small text-muted mb-0">Tersedia: {{ $item->stok }} Buku</p>
                            @else
                                <p class="small text-danger fw-bold mb-0">Sedang Kosong</p>
                            @endif
                        </div>
                    </div>
                @empty
                    {{-- Tampilan jika tidak ada buku di database --}}
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada koleksi buku saat ini.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="text-center mt-5">
                <a href="{{ route('login') }}" class="btn btn-custom-outline">Lihat Semua Koleksi &rarr;</a>
            </div>
        </div>
    </section>

    <section id="cara-pinjam" style="padding: 120px 0; position: relative; scroll-margin-top: 50px;">
        <div class="container">
            
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center" data-aos="fade-down">
                    <h2 class="section-title">Cara Pinjam Buku?</h2>
                    <h3 class="fw-bold">Gampang Banget!</h3>
                    <p class="lead text-muted">Ikuti 3 langkah mudah ini buat mengamankan buku fisik incaranmu tanpa harus rebutan.</p>
                </div>
            </div>

            <div class="row text-center justify-content-center">
                
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-circle mx-auto mb-3">1</div> 
                    <h5 class="fw-bold">Daftar / Login</h5>
                    <p class="small text-muted">Masuk pakai akun siswamu untuk mulai menjelajahi rak buku virtual.</p>
                </div>

                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-circle mx-auto mb-3">2</div>
                    <h5 class="fw-bold">Booking Bukunya</h5>
                    <p class="small text-muted">Cek stoknya, pilih buku yang kamu mau, lalu klik tombol "Pinjam" buat nge-booking.</p>
                </div>

                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-circle mx-auto mb-3">3</div>
                    <h5 class="fw-bold">Ambil di Perpus</h5>
                    <p class="small text-muted">Datang ke petugas perpus, tunjukkan status booking-mu, dan buku siap dibawa pulang!</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 stats-section text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="flip-left">
                {{-- Menggunakan number_format agar jika angkanya ribuan ada pemisahnya (misal: 1.500) --}}
                <div class="stats-number">{{ number_format($totalBuku, 0, ',', '.') }}+</div>
                <p class="h5 fw-bold text-uppercase" style="letter-spacing: 2px;">Buku Digital</p>
            </div>
            
            <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="100">
                <div class="stats-number">{{ number_format($totalUser, 0, ',', '.') }}+</div>
                <p class="h5 fw-bold text-uppercase" style="letter-spacing: 2px;">Besties Bergabung</p>
            </div>
            
            <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="200">
                <div class="stats-number">24H</div>
                <p class="h5 fw-bold text-uppercase" style="letter-spacing: 2px;">Selalu Online</p>
            </div>
        </div>
    </div>
    </section>

    <footer id="tentang" class="pt-5 pb-4 text-center text-lg-start bg-white" style="position: relative;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold" style="color: #333;"><i class="bi bi-emoji-smile me-2"></i>Tentang Kami</h5>
                    <p class="small text-muted" style="line-height: 1.6;">
                        Perpustakaan Digital SMK Hebat hadir dengan wajah baru! Teman setia belajarmu yang asik dan nggak ngebosenin. Kami berkomitmen meningkatkan literasi siswa dengan cara yang menyenangkan.
                    </p>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold" style="color: #333;">Contact Us</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Jl. Pendidikan No. 123</li>
                        <li class="mb-2"><i class="bi bi-envelope-fill text-danger me-2"></i> perpus@smkhebat.sch.id</li>
                        <li class="mb-2"><i class="bi bi-instagram text-danger me-2"></i> @smkhebat_library</li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-uppercase mb-3 fw-bold" style="color: #333;">Jam Buka</h5>
                    <div class="bg-light p-3 rounded border">
                        <p class="mb-1 small fw-bold text-dark">Senin - Jumat: 07.00 - 16.00</p>
                        <p class="mb-0 small fw-bold text-danger">Online: 24 Jam Nonstop</p>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-center small text-muted">
                &copy; {{ date('Y') }} <strong>SMK Hebat</strong>. Made with <i class="bi bi-heart-fill text-danger"></i> by Mutia Fauziah.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 50,
            duration: 800
        });
    </script>
</body>
</html>