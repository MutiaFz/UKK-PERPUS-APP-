<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <style>
        :root {
            --h2h-blue-dark: #349bbb; /* Lebih gelap dari #A8CEF3 */
            --h2h-pink: #FF85A1;
            --h2h-shadow: rgba(0, 0, 0, 0.15);
        }

        /* Background Sidebar */
        #accordionSidebar {
            background-color: var(--h2h-blue-dark) !important;
            box-shadow: 4px 0 12px var(--h2h-shadow);
        }

        /* Semua Text & Icon Jadi White */
        .sidebar .nav-link,
        .sidebar-brand-text,
        .sidebar-brand-icon i,
        .sidebar .nav-link i,
        .sidebar-heading {
            color: #ffffff !important;
        }

        /* Hover Effect */
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: 0.3s ease;
        }

        /* Menu Aktif */
        .nav-item.active .nav-link {
            background-color: var(--h2h-navy);
            border-radius: 0px;
            font-weight: 600;
            color: #ffffff !important;
        }

        /* Divider */
        hr.sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.4);
        }

        /* Perkecil Logo Icon */
        .sidebar-brand-icon i {
            font-size: 15px !important;
        }

        /* Perkecil Tulisan Brand */
        .sidebar-brand-text {
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
    </style>

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
        href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-heart"></i>
        </div>
        <div class="sidebar-brand-text mx-2">Books2Hearts</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ $menuDashboard ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Data User
    </div>

    <li class="nav-item {{ $menuAdminUser ?? '' }}">
        <a class="nav-link" href="{{ route('user.index') }}">
            <i class="fas fa-user-tie"></i>
            <span>Data Anggota</span></a>
    </li>
    
     <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Koleksi & Transaksi
    </div>

    <li class="nav-item {{ $menuKategori ?? '' }}">
        <a class="nav-link" href="{{ route('kategori.index') }}">
            <i class="fas fa-tags"></i>
            <span>Kategori Buku</span></a>

    </li>
    <li class="nav-item {{ $menuDataBuku ?? '' }}">
        <a class="nav-link" href="{{ route('buku.index') }}">
            <i class="fas fa-book-open"></i>
            <span>Data Buku</span></a>
    </li>


    <li class="nav-item {{ $menuTransaksi?? '' }}">
        <a class="nav-link" href="{{ route('transaksi.index') }}">
            <i class="fas fa-hand-holding-heart"></i>
            <span>Transaksi</span></a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
