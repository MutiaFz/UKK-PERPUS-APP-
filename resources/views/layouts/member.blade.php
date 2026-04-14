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
        :root { --h2h-blue-light: #CDE4F8; --h2h-navy: #1B2F58; --h2h-pink: #FF85A1; }
        body {
            font-family: 'Poppins', sans-serif; color: var(--h2h-navy); background-color: var(--h2h-blue-light);
            background-image: linear-gradient(90deg, rgba(255,255,255,.5) 50%, transparent 50%), linear-gradient(rgba(255,255,255,.5) 50%, transparent 50%);
            background-size: 50px 50px; padding-top: 80px; padding-bottom: 50px;
        }
        .navbar { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(10px); border-bottom: 2px solid var(--h2h-navy); }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; color: var(--h2h-navy) !important; }
        .nav-pills .nav-link { color: var(--h2h-navy); font-weight: 600; border-radius: 50px; padding: 8px 20px; margin: 0 5px; }
        .nav-pills .nav-link.active { background-color: var(--h2h-navy); color: white; box-shadow: 3px 3px 0px var(--h2h-pink); }
        .card-custom { background: white; border: 2px solid var(--h2h-navy); border-radius: 20px; padding: 2rem; box-shadow: 6px 6px 0px rgba(27, 47, 88, 0.1); margin-bottom: 20px; }
        .section-title { font-family: 'Caveat', cursive; color: var(--h2h-navy); font-size: 2.2rem; position: relative; display: inline-block; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div id="wrapper">
        <nav class="navbar fixed-top shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="#"><i class="bi bi-heart-fill text-danger me-2"></i>BookS2<span class="text-primary">Hearts</span></a>
                <div class="d-flex align-items-center">
                    <button class="btn btn-light border-dark fw-bold">
                        <i class="bi bi-person-circle text-primary me-1"></i> Profil
                    </button>
                </div>
            </div>
        </nav>

        <nav class="navbar navbar-expand-md p-0 mb-4 mx-auto" style="max-width: fit-content;">
            <div class="bg-white p-2 rounded-2 rounded-md-pill border border-2 border-dark shadow-sm">
                <ul class="nav nav-pills text-center">
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-grid me-1"></i> Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cart-check me-1"></i> Peminjaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-arrow-return-left me-1"></i> Pengembalian</a></li>
                </ul>
            </div>
        </nav>

        <div class="container">
            @yield('content')
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>