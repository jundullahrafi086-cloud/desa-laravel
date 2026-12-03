@extends('layouts.app')

@section('auth')
<style>
.auth-bg {
    min-height: 100vh;
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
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

.form-label {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.88rem;
    margin-bottom: 0.35rem;
}

.form-control,
.form-select {
    border-radius: 10px;
    padding: 0.6rem 0.95rem;
    font-size: 0.92rem;
    border: 1.5px solid #cbd5e1;
}

.form-select {
    padding-right: 2.25rem;
}

.form-control:focus,
.form-select:focus {
    border-color: #11998e;
    box-shadow: 0 0 0 0.2rem rgba(17, 153, 142, 0.15);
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
    <div class="col-12 col-sm-11 col-md-9 col-lg-7 col-xl-6 mx-auto">
        <div class="card shadow-lg border-0 overflow-hidden">

            {{-- HEADER KARTU --}}
            <div class="card-header border-0 text-center py-4 bg-light">
                <a href="/" class="d-inline-block">
                    <img src="{{ isset($logo) && $logo->logo ? asset('storage/' . $logo->logo) : asset('assets/img/logo.png') }}"
                         style="max-height: 80px; width: auto; object-fit: contain;"
                         alt="Logo Desa">
                </a>
                <h3 class="fw-bold mt-2 mb-1">Pendaftaran Akun Warga</h3>
                <p class="text-muted mb-0 small">
                    Daftar akun untuk mengajukan permohonan surat dan menerima notifikasi layanan {{ $nm_desa ?? 'Desa Kertamukti' }}
                </p>
            </div>

            {{-- BODY KARTU --}}
            <div class="card-body p-4 p-sm-5">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="fw-bold mb-1">Mohon periksa kembali data pendaftaran Anda:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Lengkap (Sesuai KTP) <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="nik" class="form-label">NIK (16 Digit) <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nik') is-invalid @enderror"
                                   id="nik"
                                   name="nik"
                                   value="{{ old('nik') }}"
                                   placeholder="Masukkan 16 digit NIK"
                                   maxlength="16"
                                   inputmode="numeric"
                                   pattern="[0-9]{16}"
                                   required>
                        </div>

                        <div class="col-md-6 col-6">
                            <label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('rt') is-invalid @enderror"
                                   id="rt"
                                   name="rt"
                                   value="{{ old('rt') }}"
                                   placeholder="Contoh: 001"
                                   maxlength="10"
                                   required>
                        </div>

                        <div class="col-md-6 col-6">
                            <label for="rw" class="form-label">RW <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('rw') is-invalid @enderror"
                                   id="rw"
                                   name="rw"
                                   value="{{ old('rw') }}"
                                   placeholder="Contoh: 001"
                                   maxlength="10"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="kepunduhan" class="form-label">Kepunduhan / Dusun <span class="text-danger">*</span></label>
                            @php
                                $kepunduhanList = [
                                    'Kertamukti',
                                    'Cibuyut',
                                    'Karangmukti',
                                    'Sukamaju',
                                    'Jamilega',
                                    'Mulyarasa',
                                ];
                            @endphp
                            <select class="form-select @error('kepunduhan') is-invalid @enderror"
                                    id="kepunduhan"
                                    name="kepunduhan"
                                    required>
                                <option value="" disabled {{ old('kepunduhan') ? '' : 'selected' }}>-- Pilih Kepunduhan --</option>
                                @foreach ($kepunduhanList as $dusun)
                                    <option value="{{ $dusun }}" {{ old('kepunduhan') === $dusun ? 'selected' : '' }}>
                                        Kepunduhan {{ $dusun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="desa" class="form-label">Desa <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('desa') is-invalid @enderror"
                                   id="desa"
                                   name="desa"
                                   value="{{ old('desa', $nm_desa ?? 'Desa Kertamukti') }}"
                                   placeholder="Nama Desa"
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 5 karakter"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-auth-green btn-lg fw-bold">
                            Daftar Akun Warga
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-2 small">
                        Sudah punya akun?
                        <a class="text-auth-green fw-bold ms-1" href="{{ route('login') }}">Masuk di Sini</a>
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
