<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Books2Hearts 🎀</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            /* Palette Hearts2Hearts */
            --h2h-blue-light: #CDE4F8;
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- CARD LOGIN (LURUS & RAPI) --- */
        .login-card {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 12px;
            box-shadow: 8px 8px 0px rgba(27, 47, 88, 0.15); 
            overflow: hidden;
            width: 100%;
            max-width: 850px;
        }

        .login-image {
            background-image: url('https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            border-right: 2px solid var(--h2h-navy);
            position: relative;
            min-height: 100%;
        }

        .login-image::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(27, 47, 88, 0.2); 
        }

        /* --- TYPOGRAPHY --- */
        .brand-title {
            font-family: 'Caveat', cursive; 
            font-size: 2.5rem;
            color: var(--h2h-navy);
            margin-bottom: 0.5rem;
        }

        /* --- CUSTOM TABS PILIHAN ROLE --- */
        .role-tabs {
            background-color: var(--h2h-silver);
            border-radius: 10px;
            padding: 5px;
            border: 1px solid #ddd;
        }
        
        .role-tabs .nav-link {
            color: var(--h2h-navy);
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .role-tabs .nav-link:hover:not(.active) {
            background-color: var(--h2h-blue-light);
            color: var(--h2h-navy);
        }

        .role-tabs .nav-link.active {
            background-color: var(--h2h-navy) !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* --- INPUT FORM --- */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.95rem;
            background-color: #fff;
        }

        .form-control:focus {
            border-color: var(--h2h-pink);
            box-shadow: 0 0 0 3px rgba(255, 133, 161, 0.2);
            outline: none;
        }

        /* --- TOMBOL --- */
        .btn-login {
            background-color: var(--h2h-navy);
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            border: none;
            width: 100%;
            transition: background-color 0.2s; 
        }

        .btn-login:hover {
            background-color: var(--h2h-pink);
            color: white;
        }

        .text-link {
            color: var(--h2h-navy);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .text-link:hover {
            color: var(--h2h-pink);
            text-decoration: underline;
        }

    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        
        <div class="card login-card">
            <div class="row g-0">
                
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="login-image"></div>
                </div>

                <div class="col-lg-6">
                    <div class="p-5">
                        <div class="text-center mb-4">
                            <h1 class="brand-title">Books2Hearts</h1>
                            <p class="text-muted small">Silakan masuk ke akun perpustakaanmu</p>
                        </div>

                        <ul class="nav nav-pills nav-justified role-tabs mb-4" id="loginTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="siswa-tab" data-bs-toggle="pill" data-bs-target="#form-container" type="button" role="tab">
                                    <i class="fas fa-user-graduate me-1"></i> Siswa
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="admin-tab" data-bs-toggle="pill" data-bs-target="#form-container" type="button" role="tab">
                                    <i class="fas fa-user-shield me-1"></i> Admin
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="loginTabsContent">
                            <div class="tab-pane fade show active" id="form-container" role="tabpanel">
                                
                                <form class="login-form" method="POST" action="{{ route('loginProses') }}">
                                    @csrf

                                    <input type="hidden" name="role_pilihan" id="role_pilihan" value="siswa">

                                    <div class="mb-3">
                                        <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror" placeholder="Masukkan Email kamu" name="email" value="{{ old('email') }}">
                                        @error('email')
                                            <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror" placeholder="Masukkan Password" name="password">
                                        @error('password')
                                            <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-login mb-3 mt-2">
                                        <i class="fas fa-sign-in-alt me-2"></i> Login Sekarang
                                    </button>

                                    <hr style="border-color: #ddd;">
                                    
                                    <div class="text-center mb-2">
                                        <small class="text-muted"> Belum Punya Akun ? <a href="{{ route('register') }}" class="text-link">Register Siswa</a></small>
                                    </div>
                                    <div class="text-center">
                                        <small class="text-muted"> Kembali Ke Beranda ? <a href="{{ route('welcome') }}" class="text-link">Klik Disini</a> </small>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    {{-- SweetAlert2 Notifikasi --}}
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1800
            })
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                showConfirmButton: true
            })
        </script>
    @endif

    <script>
    const siswaTab = document.getElementById('siswa-tab');
    const adminTab = document.getElementById('admin-tab');
    const roleInput = document.getElementById('role_pilihan');

    siswaTab.addEventListener('click', function() {
        roleInput.value = 'siswa';
    });

    adminTab.addEventListener('click', function() {
        roleInput.value = 'admin';
    });
    </script>

</body>
</html>