@extends('layouts.app')

@section('auth')
<style>
.auth-bg {
    min-height: 100vh;
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem;
    position: relative;
    overflow: hidden;
}

.auth-bg::before {
    content: '';
    position: absolute;
    inset: -40%;
    background:
        radial-gradient(circle at 30% 30%, rgba(247, 247, 150, 0.35), transparent 40%),
        radial-gradient(circle at 70% 70%, rgba(255, 255, 255, 0.2), transparent 45%);
    animation: authFloat 22s linear infinite;
    z-index: 0;
}

@keyframes authFloat {
    0% { transform: rotate(0deg) scale(1); }
    50% { transform: rotate(180deg) scale(1.05); }
    100% { transform: rotate(360deg) scale(1); }
}

.auth-bg > div {
    position: relative;
    z-index: 1;
}

.card {
    border-radius: 20px;
    animation: fadeUp 0.6s ease forwards;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}

.btn-auth-green {
    background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
    color: #ffffff;
    border: none;
    box-shadow: 0 6px 18px rgba(17, 153, 142, 0.35);
    transition: all 0.25s ease;
}

.btn-auth-green:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(17, 153, 142, 0.45);
}

.text-auth-green {
    color: #11998e !important;
    text-decoration: none;
}

.text-auth-green:hover {
    text-decoration: underline;
}
</style>

<div class="auth-bg w-100">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xxl-4 mx-auto">
        <div class="card shadow-lg border-0 overflow-hidden">

            {{-- BAGIAN HEADER KARTU --}}
            <div class="card-header border-0 text-center py-4 bg-light">
                <a href="/" class="d-inline-block">
                    <img src="{{ isset($logo) && $logo->logo ? asset('storage/' . $logo->logo) : asset('assets/img/logo.png') }}"
                         style="max-height: 95px; width: auto; object-fit: contain;"
                         alt="Logo Desa">
                </a>
                <h3 class="fw-bold mt-3 mb-1">{{ $nm_desa ?? 'Desa Kertamukti' }}</h3>
                <p class="text-muted mb-0 small">Masuk ke Akun Warga / Administrator Desa</p>
            </div>

            {{-- BAGIAN BODY KARTU --}}
            <div class="card-body p-4 p-sm-5">

                @if (session('password-success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('password-success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @error('email')
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @enderror

                {{-- FORM LOGIN --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="Email">
                        <label for="email">Alamat Email</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                            placeholder="Password">
                        <label for="password">Password</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-auth-green btn-lg fw-bold">
                            Masuk
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-2 small">
                        Belum punya akun warga untuk pengajuan surat?<br>
                        <a href="{{ route('register') }}" class="fw-bold text-auth-green">Daftar Akun Warga di Sini</a>
                    </p>
                </div>

                <hr class="my-3">

                <div class="text-center">
                    <p class="mb-0 small">
                        atau kembali ke
                        <a href="/" class="fw-bold text-auth-green">Halaman Utama</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
