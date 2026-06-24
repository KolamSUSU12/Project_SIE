@extends('layouts.guest')

@section('title', 'Login')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<style>
    .bg-brand-custom { background-color: #0b347a; }
    .btn-primary-custom { background-color: #0d47a1; border-color: #0d47a1; padding: 0.8rem; font-weight: 600; }
    .btn-primary-custom:hover { background-color: #083275; }
    
    .input-group-custom { position: relative; }
    .input-group-custom .icon-left { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #6c757d; z-index: 10; }
    .input-group-custom .icon-right { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: #6c757d; z-index: 10; cursor: pointer; }
    .input-group-custom .form-control { padding-left: 2.5rem; padding-right: 2.5rem; height: 3rem; border-radius: 0.5rem; }
</style>
@endpush

@section('content')
<div class="card border-0 shadow-lg mx-auto overflow-hidden" style="max-width: 1100px; width: 100%; border-radius: 20px;">
    <div class="row g-0 h-100">
        
        <!-- ==========================================
             SISI KIRI (BIRU) 
        =========================================== -->
        <div class="col-lg-6 d-flex flex-column text-white bg-brand-custom position-relative p-0 overflow-hidden">
            
            <!-- Konten Teks -->
            <div class="p-4 p-md-5 position-relative z-2">
                
                <!-- Logo & Brand -->
                <div class="d-flex align-items-center gap-3 mb-4 mt-2">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo IRSANI" style="width: 75px; height: auto;">
                    <h3 class="fw-bold m-0 text-white" style="font-size: 1.5rem; letter-spacing: 0.5px;">IRSANI GROUP</h3>
                </div>

                <div class="mt-4 mt-lg-5">
                    <h2 class="fs-5 text-white-50 mb-1">Sistem Keuangan</h2>
                    <h1 class="fs-2 fw-bold mb-3 mb-lg-4" style="line-height: 1.2;">PT IRSANI MANDIRI<br>SEJAHTERA</h1>

                    <p class="text-white mb-4 mb-lg-5" style="max-width: 380px; font-size: 1rem; line-height: 1.5; opacity: 0.9;">
                        Solusi Manajemen Keuangan & Operasional Armada Truk Tangki CPO
                    </p>
                </div>
            </div>

            <!-- ==========================================
                 BAGIAN GAMBAR TRUK (SUDAH DI NAIKKAN KE TENGAH)
            =========================================== -->
            <!-- Ubah menjadi align-items-center agar otomatis ke tengah -->
            <div class="position-relative w-100 d-flex justify-content-center align-items-center mt-3" style="flex-grow: 1; min-height: 320px;">
                
                <!-- 1. Truk Outline -->
                <img src="{{ asset('img/truck-outline.png') }}" 
                     alt="Truk Outline" 
                     class="position-absolute bottom-0 start-0 w-100 z-0" 
                     style="object-fit: cover; object-position: bottom; max-height: 150px; opacity: 0.6;">

                <!-- 2. Truk CPO Utama -->
                <!-- Menambahkan transform: translateY untuk sedikit mengangkat posisinya agar pas -->
                <img src="{{ asset('img/truck-cpo.png') }}" 
                     alt="Truk CPO" 
                     class="img-fluid position-relative z-1 px-4" 
                     style="max-height: 280px; object-fit: contain; transform: translateY(-15px);">
                     
            </div>
        </div>


        <!-- ==========================================
             SISI KANAN (PUTIH / FORM LOGIN)
        =========================================== -->
        <div class="col-lg-6 bg-white p-4 p-md-5 d-flex flex-column justify-content-center z-2">
            
            <div class="mx-auto w-100" style="max-width: 420px;">
                
                <div class="text-center mb-4 mb-lg-5">
                    <h2 class="fw-bold mb-2 fs-3 text-dark">Selamat Datang</h2>
                    <p class="text-muted" style="font-size: 0.95rem;">Masuk ke akun Anda untuk melanjutkan</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium text-dark" style="font-size: 0.9rem;">Email / Username</label>
                        <div class="input-group-custom">
                            <i class="fa-regular fa-user icon-left"></i>
                            <input type="text" id="email" name="email" value="{{ old('email') }}" 
                                   class="form-control bg-light border-0 @error('email') is-invalid @enderror" 
                                   placeholder="email@ptims.co.id" autocomplete="username" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger mt-1" style="font-size: 0.85rem;"><strong>{{ $message }}</strong></div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium text-dark" style="font-size: 0.9rem;">Password</label>
                        <div class="input-group-custom">
                            <i class="fa-solid fa-lock icon-left"></i>
                            <input type="password" id="password" name="password" 
                                   class="form-control bg-light border-0 @error('password') is-invalid @enderror" 
                                   placeholder="Masukkan password" autocomplete="current-password" required>
                            <i class="fa-regular fa-eye icon-right" id="togglePassword"></i>
                        </div>
                        @error('password')
                            <div class="text-danger mt-1" style="font-size: 0.85rem;"><strong>{{ $message }}</strong></div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted" for="remember" style="font-size: 0.875rem;">
                                Ingat saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold" style="color: #0d47a1; font-size: 0.875rem;">Lupa password?</a>
                        @endif
                    </div>

                    <div class="mb-4 p-4 rounded-3" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                        <h6 class="mb-2 fw-bold" style="font-size: 0.9rem;">Informasi akses</h6>
                        <p class="mb-2 text-muted" style="font-size: 0.85rem;">
                            Semua role dapat login lewat halaman ini.
                        </p>
                        <ul class="mb-0 text-muted ps-3" style="font-size: 0.85rem;">
                            <li class="mb-1"><strong class="text-dark">Owner / Superadmin</strong> akan diarahkan ke Dashboard.</li>
                            <li class="mb-1"><strong class="text-dark">Admin</strong> akan diarahkan ke menu Biaya Operasional.</li>
                            <li><strong class="text-dark">Pimpinan</strong> akan diarahkan ke halaman Laporan.</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-primary-custom d-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm">
                        <i class="fa-solid fa-lock"></i> Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePassword');

    if (passwordInput && togglePasswordIcon) {
        togglePasswordIcon.addEventListener('click', function() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            this.classList.toggle('fa-eye', !isHidden);
            this.classList.toggle('fa-eye-slash', isHidden);
        });
    }
</script>
@endpush