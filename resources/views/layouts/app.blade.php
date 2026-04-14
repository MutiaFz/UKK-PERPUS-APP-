@include('layouts/header')

<style>
    /* 1. DEFINISI WARNA & VARIABEL (PALETTE HEARTS2HEARTS) */
    :root {
        --h2h-blue-light: #CDE4F8; /* Biru muda background */
        --h2h-blue-check: #A8CEF3; /* Biru kotak-kotak */
        --h2h-navy: #1B2F58;       /* Navy seragam sekolah */
        --h2h-pink: #FF85A1;       /* Pink sticker accent */
        --h2h-silver: #F8F9FA;     /* Silver/White */
        --h2h-shadow: rgba(27, 47, 88, 0.15); /* Shadow Navy Transparan */
        --h2h-font-main: 'Poppins', sans-serif;
        --h2h-font-hand: 'Caveat', cursive;
    }

    /* 2. BODY & BACKGROUND (POLA GINGHAM) */
    body {
        font-family: var(--h2h-font-main);
        color: var(--h2h-navy);
        background-color: var(--h2h-blue-light) !important;
        /* Pola Kotak-kotak */
        background-image: 
            linear-gradient(90deg, rgba(255,255,255,.5) 50%, transparent 50%),
            linear-gradient(rgba(255,255,255,.5) 50%, transparent 50%);
        background-size: 50px 50px;
    }

    /* Pastikan wrapper transparan agar background body terlihat */
    #wrapper #content-wrapper {
        background-color: transparent !important; 
    }

    /* 3. SIDEBAR (NAVY STYLE) */
    .sidebar {
        background-color: var(--h2h-navy) !important;
        background-image: none !important;
        border-right: 1px solid var(--h2h-navy); /* Pembatas dengan konten */
    }

    .sidebar .nav-item .nav-link span {
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .sidebar .sidebar-brand {
        font-family: var(--h2h-font-hand);
        font-size: 1.5rem;
        letter-spacing: 1px;
        color: var(--h2h-pink) !important;
        text-shadow: 2px 2px 0px rgba(255,255,255,0.2);
    }
    
    /* Garis pemisah di sidebar */
    .sidebar hr.sidebar-divider {
        border-top: 1px solid rgba(255,255,255,0.2) !important;
    }

    /* 4. TOPBAR (GLASSMORPHISM + BORDER) */
    .topbar {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(10px);
        border-bottom: 2px solid #7FB8EE;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    /* Nama User di Topbar */
    .user-name-text {
        color: var(--h2h-navy) !important;
        font-weight: 800 !important;
        font-size: 0.9rem;
    }

    /* 5. DROPDOWN MENU (KOTAK TEGAS) */
    .dropdown-menu {
        border: 2px solid var(--h2h-navy) !important;
        padding: 0;
        overflow: hidden;
    }

    .dropdown-item {
        color: var(--h2h-navy);
        font-weight: 600;
        padding: 10px 20px;
    }

    .dropdown-item:hover {
        background-color: var(--h2h-navy);
        color: white;
    }

    .dropdown-item i {
        color: var(--h2h-navy); /* Icon warna navy */
    }
    .dropdown-item:hover i {
        color: white;
    }

    /* 6. CARD / KONTEN UTAMA (KERTAS SEKOLAH) */
    .card {
        border: 2px solid var(--h2h-navy);
        border-radius: 20px;
        box-shadow: 8px 8px 0px var(--h2h-shadow); /* Hard Shadow */
        transition: transform 0.2s;
    }

    /* Efek hover pada card agar interaktif */

    .card-header {
        background-color: white;
        border-bottom: 2px solid var(--h2h-navy);
        border-radius: 18px 18px 0 0 !important;
        font-weight: 800;
        color: var(--h2h-navy);
        font-family: var(--h2h-font-main);
    }

    /* 7. BUTTONS & UTILITIES */
    
    /* Tombol Scroll to Top */
    .scroll-to-top {
        background-color: var(--h2h-navy) !important;
        border: 2px solid white;
        box-shadow: 4px 4px 0px var(--h2h-pink);
    }
    .scroll-to-top:hover {
        background-color: var(--h2h-pink) !important;
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0px var(--h2h-navy);
    }

    /* Judul Halaman (h1) */
    .h3.mb-0.text-gray-800 {
        color: var(--h2h-navy) !important;
        font-weight: 800;
        font-family: var(--h2h-font-hand); /* Font tulisan tangan */
        font-size: 2.5rem;
        text-shadow: 2px 2px 0px white;
    }

    /* Custom Badge */
    .badge-h2h-pink {
        background-color: var(--h2h-pink);
        color: white;
        border: 2px solid var(--h2h-navy);
        border-radius: 10px;
        padding: 5px 10px;
        font-weight: 700;
        box-shadow: 2px 2px 0px rgba(0,0,0,0.1);
    }

    .badge-h2h-blue {
        background-color: var(--h2h-blue-check);
        color: var(--h2h-navy);
        border: 2px solid var(--h2h-navy);
        border-radius: 10px;
        padding: 5px 10px;
        font-weight: 700;
        box-shadow: 2px 2px 0px rgba(0,0,0,0.1);
    }
    
    /* Footer Bawah */
    footer.sticky-footer {
        background-color: rgba(255,255,255,0.9) !important;
        border-top: 2px solid #7FB8EE;;
        backdrop-filter: blur(5px);
    }
    
    footer span {
        color: var(--h2h-navy);
        font-weight: 700;
    }
</style>

<body id="page-top">

    <div id="wrapper">

        @include('layouts/sidebar')

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" style="color: var(--h2h-pink);">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="dropdown-item" href="{{ route('logout')}}" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>    
                        </li>

                    </ul>

                </nav>
                <div class="container-fluid">

                    @yield('content')

                </div>
                </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; {{ date('Y') }} <strong>SMK Hebat</strong>. Made with <i class="fas fa-heart text-danger"></i> by Mutia.</span>
                    </div>
                </div>
            </footer>
            </div>
        </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-gray-800" id="exampleModalLabel">Yakin Mau Logout?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <a class="btn btn-primary" href="{{ route('logout')}}" style="background-color: var(--h2h-pink); border-color: var(--h2h-pink); border-radius: 10px;">Logout</a>
                </div>
            </div>
        </div>
    </div>

@include('layouts/footer')