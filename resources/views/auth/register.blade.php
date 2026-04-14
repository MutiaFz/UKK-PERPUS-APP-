<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Books2Hearts 🎀</title>
    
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
            /* Background pola kotak-kotak tetap ada supaya tidak sepi */
            background-image: 
                linear-gradient(90deg, rgba(255,255,255,.5) 50%, transparent 50%),
                linear-gradient(rgba(255,255,255,.5) 50%, transparent 50%);
            background-size: 50px 50px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0; /* Padding diperbesar agar rapi saat form panjang */
        }

        /* --- CARD LOGIN/REGISTER (LURUS & RAPI) --- */
        .login-card {
            background: white;
            border: 2px solid var(--h2h-navy);
            border-radius: 12px;
            box-shadow: 8px 8px 0px rgba(27, 47, 88, 0.15); 
            overflow: hidden;
            width: 100%;
            max-width: 900px; 
        }

        /* Kolom Gambar Kiri */
        .login-image {
            background-image: url('https://images.unsplash.com/photo-1456615074700-1dc12aa7364d?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            border-right: 2px solid var(--h2h-navy);
            position: relative;
            min-height: 100%;
        }

        /* Overlay warna biru transparan di gambar */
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
            margin-bottom: 0.2rem;
        }

        /* --- INPUT FORM --- */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 0.9rem;
            background-color: #fff;
        }

        .form-control:focus, .form-select:focus {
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
                
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="login-image"></div>
                </div>

                <div class="col-lg-7">
                    <div class="p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="brand-title">Books2Hearts</h1>
                            <p class="text-muted small">Mari bergabung menjadi anggota perpustakaan!</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Masukkan nama..." value="{{ old('name') }}" minlength="3" required>
                                    @error('name') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="nama@sekolah.sch.id" value="{{ old('email') }}" required>
                                    @error('email') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <select class="form-select @error('kelas') is-invalid @enderror" id="kelas" name="kelas" required>
                                        <option value="" disabled selected>-- Pilih Kelas Anda --</option>
                                        
                                        <optgroup label="Kelas X (Sepuluh)">
                                            <option value="X RPL" {{ old('kelas') == 'X RPL' ? 'selected' : '' }}>X RPL</option>
                                            <option value="X TKJ" {{ old('kelas') == 'X TKJ' ? 'selected' : '' }}>X TKJ</option>
                                            <option value="X AKL" {{ old('kelas') == 'X AKL' ? 'selected' : '' }}>X AKL</option>
                                        </optgroup>
                                
                                        <optgroup label="Kelas XI (Sebelas)">
                                            <option value="XI RPL" {{ old('kelas') == 'XI RPL' ? 'selected' : '' }}>XI RPL</option>
                                            <option value="XI TKJ" {{ old('kelas') == 'XI TKJ' ? 'selected' : '' }}>XI TKJ</option>
                                            <option value="XI AKL" {{ old('kelas') == 'XI AKL' ? 'selected' : '' }}>XI AKL</option>
                                        </optgroup>
                                
                                        <optgroup label="Kelas XII (Dua Belas)">
                                            <option value="XII RPL" {{ old('kelas') == 'XII RPL' ? 'selected' : '' }}>XII RPL</option>
                                            <option value="XII TKJ" {{ old('kelas') == 'XII TKJ' ? 'selected' : '' }}>XII TKJ</option>
                                            <option value="XII AKL" {{ old('kelas') == 'XII AKL' ? 'selected' : '' }}>XII AKL</option>
                                        </optgroup>
                                    </select>
                                    @error('kelas') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_telepon" class="form-label">No. Telepon / WhatsApp</label>
                                    <input type="tel" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" placeholder="08..." value="{{ old('no_telepon') }}" minlength="10" maxlength="13" required>
                                    @error('no_telepon') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat domisili..." minlength="10" required>{{ old('alamat') }}</textarea>
                                @error('alamat') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter..." minlength="6" required>
                                    @error('password') <small class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password..." minlength="6" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login mb-3">
                                Daftar Akun
                            </button>

                            <hr>
                            <div class="text-center">
                                <small> Sudah Punya Akun? <a href="{{ route('login') }}" class="text-link">Login Disini!</a></small>
                            </div>
                            <div class="text-center mt-1">
                                <small> Kembali Ke Beranda? <a href="{{ route('welcome') }}" class="text-link">Klik Disini</a> </small>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>