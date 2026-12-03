@extends('layouts.main')

@section('content')
<style>
  .profil-hero {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 3rem 0;
    margin-top: -20px;
    margin-bottom: 2.5rem;
    border-radius: 0 0 40px 0;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(17, 153, 142, 0.15);
  }

  .profil-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 150%;
    height: 150%;
    background: radial-gradient(circle, rgba(247, 247, 150, 0.3) 0%, transparent 70%);
    animation: floatBg 20s infinite linear;
  }

  @keyframes floatBg {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .profil-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
    border: 1px solid #e2e8f0;
    position: relative;
    overflow: hidden;
    scroll-margin-top: 110px;
  }

  .profil-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
  }

  .profil-avatar-wrap {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 1rem;
    border: 4px solid #e2f7ec;
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.18);
    background: #f0fdf4;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .profil-avatar-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .profil-avatar-placeholder {
    font-size: 4rem;
    color: #11998e;
    line-height: 1;
  }

  .section-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.35rem;
    margin-bottom: 1.35rem;
  }

  .section-box-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: #0f766e;
    padding-bottom: 0.65rem;
    margin-bottom: 1.15rem;
    border-bottom: 1.5px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 0.55rem;
  }

  .form-label {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
    display: block;
  }

  .form-control {
    height: 45px;
    border-radius: 10px;
    padding: 0.55rem 0.95rem;
    font-size: 0.94rem;
    border: 1.5px solid #cbd5e1;
    background-color: #ffffff;
  }

  input[type="file"].form-control {
    height: auto;
    padding: 0.5rem 0.8rem;
  }

  .form-select {
    height: 45px;
    border-radius: 10px;
    padding: 0.55rem 2.5rem 0.55rem 0.95rem;
    font-size: 0.94rem;
    border: 1.5px solid #cbd5e1;
    background-color: #ffffff;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #11998e;
    box-shadow: 0 0 0 0.22rem rgba(17, 153, 142, 0.14);
  }

  .btn-save-profil {
    background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
    color: #fff;
    font-weight: 700;
    padding: 0.75rem 1.8rem;
    border-radius: 12px;
    border: none;
    box-shadow: 0 8px 18px rgba(17, 153, 142, 0.22);
    transition: all 0.25s ease;
  }

  .btn-save-profil:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(17, 153, 142, 0.32);
    color: #fff;
  }
</style>

<!-- Hero -->
<div class="profil-hero">
  <div class="container position-relative" style="z-index: 2;">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div>
        <h1 class="display-6 fw-bold mb-2">
          <i class="bi bi-person-badge-fill me-2"></i>Profil Akun Warga
        </h1>
        <p class="mb-0" style="opacity: 0.95;">
          Perbarui foto profil, identitas, alamat domisili, dan keamanan password akun Anda.
        </p>
      </div>
      <a href="/layanan#riwayat-pengajuan" class="btn btn-light fw-semibold rounded-3 px-3 py-2 text-success">
        <i class="bi bi-file-earmark-text me-1"></i>Ke Layanan &amp; Riwayat Surat
      </a>
    </div>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4 align-items-start">
    <!-- Kolom Kiri: Ringkasan Profil & Foto -->
    <div class="col-lg-4">
      <div class="profil-card p-4 text-center">
        <div class="profil-avatar-wrap">
          @if($user->foto)
            <img id="avatarPreview" src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil {{ $user->name }}">
          @else
            <img id="avatarPreview" src="" alt="Foto Profil" class="d-none">
            <i id="avatarPlaceholder" class="bi bi-person-fill profil-avatar-placeholder"></i>
          @endif
        </div>

        <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
        <p class="text-muted small mb-2">{{ $user->email }}</p>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill mb-3">
          Akun Warga {{ $nm_desa ?? 'Desa Kertamukti' }}
        </span>

        <hr class="my-3">

        <div class="text-start small text-muted">
          <div class="d-flex justify-content-between py-1">
            <span>NIK:</span>
            <strong class="text-dark">{{ $user->nik ?: '-' }}</strong>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span>RT / RW:</span>
            <strong class="text-dark">{{ $user->rt ? 'RT ' . $user->rt : '-' }} / {{ $user->rw ? 'RW ' . $user->rw : '-' }}</strong>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span>Kepunduhan:</span>
            <strong class="text-dark">{{ $user->kepunduhan ?: '-' }}</strong>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span>Desa:</span>
            <strong class="text-dark">{{ $user->desa ?: ($nm_desa ?? 'Desa Kertamukti') }}</strong>
          </div>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Form Edit Profil & Form Ganti Password -->
    <div class="col-lg-8">
      <!-- Card 1: Edit Profil & Alamat -->
      <div class="profil-card p-4 mb-4">
        <h4 class="fw-bold text-dark mb-1">
          <i class="bi bi-pencil-square me-2 text-success"></i>Edit Profil &amp; Alamat
        </h4>
        <p class="text-muted small mb-4">Perubahan data di sini otomatis digunakan saat Anda mengajukan permohonan surat.</p>

        @if (session()->has('success'))
          <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <div class="fw-bold mb-1">Mohon periksa kembali data profil Anda:</div>
            <ul class="mb-0 ps-3 small">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <form action="{{ route('warga.profil.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <!-- Foto Profil -->
          <div class="section-box">
            <div class="section-box-title">
              <i class="bi bi-camera-fill"></i>
              <span>Foto Profil</span>
            </div>
            <div>
              <label for="foto" class="form-label">Tambah / Ganti Foto Profil <span class="text-muted fw-normal">(Opsional)</span></label>
              <input type="file"
                     class="form-control @error('foto') is-invalid @enderror"
                     id="foto"
                     name="foto"
                     accept=".jpg,.jpeg,.png,.webp">
              <small class="text-muted d-block mt-1">Format JPG, PNG, atau WEBP, maksimal ukuran 3 MB.</small>
              @if($user->foto)
                <div class="form-check mt-2">
                  <input class="form-check-input" type="checkbox" value="1" id="hapus_foto" name="hapus_foto">
                  <label class="form-check-label text-danger small" for="hapus_foto">
                    Hapus foto profil saat ini
                  </label>
                </div>
              @endif
            </div>
          </div>

          <!-- Data Identitas -->
          <div class="section-box">
            <div class="section-box-title">
              <i class="bi bi-person-vcard-fill"></i>
              <span>Identitas Warga</span>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required>
              </div>
              <div class="col-md-6">
                <label for="nik" class="form-label">NIK (16 Digit) <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('nik') is-invalid @enderror"
                       id="nik"
                       name="nik"
                       value="{{ old('nik', $user->nik) }}"
                       maxlength="16"
                       inputmode="numeric"
                       pattern="[0-9]{16}"
                       required>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       required>
              </div>
              <div class="col-md-6">
                <label for="no_hp" class="form-label">No. HP / WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
                <input type="text"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       id="no_hp"
                       name="no_hp"
                       value="{{ old('no_hp', $user->no_hp) }}"
                       placeholder="Contoh: 081234567890">
              </div>
            </div>
          </div>

          <!-- Alamat Domisili -->
          <div class="section-box">
            <div class="section-box-title">
              <i class="bi bi-geo-alt-fill"></i>
              <span>Alamat Warga (RT, RW, Kepunduhan, Desa)</span>
            </div>
            <div class="row g-3">
              <div class="col-md-6 col-6">
                <label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('rt') is-invalid @enderror"
                       id="rt"
                       name="rt"
                       value="{{ old('rt', $user->rt) }}"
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
                       value="{{ old('rw', $user->rw) }}"
                       placeholder="Contoh: 001"
                       maxlength="10"
                       required>
              </div>
              <div class="col-md-6">
                <label for="kepunduhan" class="form-label">Kepunduhan / Dusun <span class="text-danger">*</span></label>
                @php
                  $kepunduhanList = ['Kertamukti', 'Cibuyut', 'Karangmukti', 'Sukamaju', 'Jamilega', 'Mulyarasa'];
                  $selectedKep = old('kepunduhan', $user->kepunduhan);
                @endphp
                <select class="form-select @error('kepunduhan') is-invalid @enderror"
                        id="kepunduhan"
                        name="kepunduhan"
                        required>
                  <option value="" disabled {{ $selectedKep ? '' : 'selected' }}>-- Pilih Kepunduhan --</option>
                  @foreach ($kepunduhanList as $dusun)
                    <option value="{{ $dusun }}" {{ $selectedKep === $dusun ? 'selected' : '' }}>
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
                       value="{{ old('desa', $user->desa ?: ($nm_desa ?? 'Desa Kertamukti')) }}"
                       required>
              </div>
            </div>
          </div>

          <div class="d-grid d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-save-profil">
              <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan Profil
            </button>
          </div>
        </form>
      </div>

      <!-- Card 2: Ganti Password -->
      <div id="ganti-password" class="profil-card p-4">
        <h4 class="fw-bold text-dark mb-1">
          <i class="bi bi-shield-lock-fill me-2 text-success"></i>Ganti Password
        </h4>
        <p class="text-muted small mb-4">Gunakan password yang kuat dan mudah Anda ingat untuk menjaga keamanan akun.</p>

        @if (session()->has('password_success'))
          <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('password_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if ($errors->passwordUpdate->any())
          <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <ul class="mb-0 ps-3 small">
              @foreach ($errors->passwordUpdate->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <form action="{{ route('warga.profil.password') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row g-3 mb-4">
            <div class="col-12">
              <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
              <input type="password"
                     class="form-control"
                     id="current_password"
                     name="current_password"
                     placeholder="Masukkan password Anda saat ini"
                     required>
            </div>
            <div class="col-md-6">
              <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
              <input type="password"
                     class="form-control"
                     id="password"
                     name="password"
                     placeholder="Minimal 5 karakter"
                     required>
            </div>
            <div class="col-md-6">
              <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
              <input type="password"
                     class="form-control"
                     id="password_confirmation"
                     name="password_confirmation"
                     placeholder="Ulangi password baru"
                     required>
            </div>
          </div>

          <div class="d-grid d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-save-profil">
              <i class="bi bi-key-fill me-2"></i>Perbarui Password
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const fotoInput = document.getElementById('foto');
  const avatarPreview = document.getElementById('avatarPreview');
  const avatarPlaceholder = document.getElementById('avatarPlaceholder');

  if (fotoInput && avatarPreview) {
    fotoInput.addEventListener('change', function () {
      if (this.files && this.files[0]) {
        avatarPreview.src = URL.createObjectURL(this.files[0]);
        avatarPreview.classList.remove('d-none');
        if (avatarPlaceholder) {
          avatarPlaceholder.classList.add('d-none');
        }
      }
    });
  }
});
</script>
@endpush
