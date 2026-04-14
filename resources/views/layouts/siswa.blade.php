<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - BookS2Hearts</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --h2h-blue-light: #CDE4F8;
            --h2h-blue-check: #A8CEF3;
            --h2h-navy: #1B2F58;
            --h2h-pink: #FF85A1;
            --h2h-silver: #F8F9FA;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--h2h-navy);
            background-color: var(--h2h-blue-light);
            background-image: 
                linear-gradient(90deg, rgba(255,255,255,.5) 50%, transparent 50%),
                linear-gradient(rgba(255,255,255,.5) 50%, transparent 50%);
            background-size: 50px 50px;
            padding-top: 80px; 
            padding-bottom: 50px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--h2h-navy);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--h2h-navy) !important;
        }

        /* Nav Pills Custom (Untuk Menu Tab) */
        .nav-pills .nav-link {
            color: var(--h2h-navy);
            font-weight: 600;
            border-radius: 50px;
            padding: 8px 20px;
            margin: 0 5px;
            border: 2px solid transparent;
        }
        
        .nav-pills .nav-link:hover {
            border-color: var(--h2h-pink);
            background: white;
        }

        .nav-pills .nav-link.active {
            background-color: var(--h2h-navy);
            color: white;
            border-color: var(--h2h-navy);
            box-shadow: 3px 3px 0px var(--h2h-pink);
            transform: translateY(-2px);
        }

        /* Cards & UI Elements */
        .card-custom {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 6px 6px 0px rgba(27, 47, 88, 0.1);
            margin-bottom: 20px;
        }

        .section-title {
            font-family: 'Caveat', cursive;
            color: var(--h2h-navy);
            font-size: 2.2rem;
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        .section-title::after {
            content: ''; display: block; width: 100%; height: 8px; background: var(--h2h-pink);
            opacity: 0.5; position: absolute; bottom: 5px; left: 0; z-index: -1; transform: rotate(-1deg);
        }

        .book-card {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 15px;
            padding: 10px;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
        }
        .book-card:hover {
            transform: translateY(-5px) rotate(1deg);
            box-shadow: 6px 6px 0px var(--h2h-blue-check);
        }
        .book-cover {
            width: 100%; height: 200px; object-fit: cover; border-radius: 10px;
            border: 1px solid #eee; margin-bottom: 10px;
        }

        .btn-custom {
            background-color: var(--h2h-navy); color: white; border: 2px solid var(--h2h-navy);
            border-radius: 50px; font-weight: 600; padding: 6px 15px;
            box-shadow: 2px 2px 0px var(--h2h-pink); transition: 0.2s;
        }
        .btn-custom:hover {
            background-color: var(--h2h-pink); border-color: var(--h2h-pink); color: white;
            transform: translate(1px, 1px); box-shadow: none;
        }

        /* Table Custom */
        .table-custom { border-collapse: separate; border-spacing: 0 10px; }
        .table-custom tr { background: white; box-shadow: 3px 3px 0px rgba(0,0,0,0.05); }
        .table-custom td, .table-custom th { border-top: 2px solid var(--h2h-navy) !important; border-bottom: 2px solid var(--h2h-navy) !important; vertical-align: middle; }
        .table-custom td:first-child, .table-custom th:first-child { border-left: 2px solid var(--h2h-navy) !important; border-radius: 10px 0 0 10px; }
        .table-custom td:last-child, .table-custom th:last-child { border-right: 2px solid var(--h2h-navy) !important; border-radius: 0 10px 10px 0; }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <nav class="navbar fixed-top shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="#"><i class="bi bi-heart-fill text-danger me-2"></i>BookS2<span class="text-primary">Hearts</span></a>
                
                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        <button class="btn btn-light border-dark fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle text-primary me-1"></i> {{ Auth::user()->name ?? 'Siswa Hebat' }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-dark">
                            <li><a class="dropdown-item fw-bold text-danger" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <nav class="navbar navbar-expand-md p-0 mb-4 mx-auto" style="max-width: fit-content;">
            
            <button class="navbar-toggler d-md-none bg-white border-2 border-dark rounded-pill px-4 py-2 mx-auto shadow-sm mb-3 w-100" type="button" data-bs-toggle="collapse" data-bs-target="#menuTabMobile">
                <i class="bi bi-list fw-bold text-dark fs-4 align-middle"></i> 
                <span class="fw-bold text-dark ms-2 align-middle">Menu Dashboard</span>
            </button>

            <div class="collapse navbar-collapse" id="menuTabMobile">
                <div class="bg-white p-2 rounded-2 rounded-md-pill border border-2 border-dark shadow-sm">
                    <ul class="nav nav-pills flex-column flex-md-row text-center">
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('siswa/dashboard*') ? 'active' : '' }} w-100 mb-1 mb-md-0" href="{{ url('/siswa/dashboard') }}">
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('siswa/kategori*') ? 'active' : '' }} w-100 mb-1 mb-md-0" href="{{ url('/siswa/kategori') }}">
                                <i class="bi bi-grid me-1"></i> Kategori Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('siswa/peminjaman*') ? 'active' : '' }} w-100 mb-1 mb-md-0" href="{{ url('/siswa/peminjaman') }}">
                                <i class="bi bi-cart-check me-1"></i> Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('siswa/pengembalian*') ? 'active' : '' }} w-100" href="{{ url('/siswa/pengembalian') }}">
                                <i class="bi bi-arrow-return-left me-1"></i> Pengembalian
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>