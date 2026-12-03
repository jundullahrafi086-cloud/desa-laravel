@extends('layouts.main')
@section('content')
<style>
  /* Hero Section */
  .hero-section {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 3.5rem 0;
    margin-top: -20px;
    margin-bottom: 2.5rem;
    border-radius: 0 0 40px 0;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(17, 153, 142, 0.15);
  }

  .hero-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 150%;
    height: 150%;
    background: radial-gradient(circle, rgba(247, 247, 150, 0.3) 0%, transparent 70%);
    animation: float 20s infinite linear;
  }

  @keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Main Container */
  .main-container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
    border: 1px solid #e2e8f0;
    margin: 0 auto 2.5rem;
    position: relative;
    z-index: 1;
    padding: 2rem 0;
    overflow: hidden;
    scroll-margin-top: 110px;
  }

  .main-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
  }

  /* Section Title */
  .section-title {
    text-align: center;
    padding: 1.5rem 1rem 2rem;
    position: relative;
  }

  .section-title h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    position: relative;
    display: inline-block;
  }

  .section-title h2::after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #11998e, #38ef7d);
    border-radius: 2px;
  }

  .section-subtitle {
    font-size: 1.05rem;
    color: #64748b;
    margin-top: 1.1rem;
    margin-bottom: 0;
  }

  /* Layanan Container */
  .layanan-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr));
    gap: 1.5rem;
    padding: 0 2.25rem 1.5rem;
  }

  /* Service Card */
  .service-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .service-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(17, 153, 142, 0.14);
    border-color: rgba(17, 153, 142, 0.35);
  }

  /* Accordion Styles */
  .accordion {
    width: 100%;
  }

  .accordion-item {
    background: transparent;
    border: none;
  }

  .accordion-button {
    background: white;
    color: #0f172a;
    font-weight: 700;
    font-size: 1.05rem;
    padding: 1.15rem 1.35rem;
    border: none;
    box-shadow: none !important;
    display: flex;
    align-items: center;
    gap: 0.9rem;
    transition: all 0.3s ease;
  }

  .accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
    color: white;
  }

  .service-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
  }

  .accordion-button:not(.collapsed) .service-icon {
    background: rgba(255, 255, 255, 0.22);
  }

  .accordion-body {
    padding: 1.35rem;
    font-size: 0.95rem;
    line-height: 1.7;
    color: #334155;
  }

  .service-footer {
    padding: 0.9rem 1.35rem;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    background: #f8fafc;
  }

  .service-meta {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    color: #64748b;
    font-size: 0.82rem;
  }

  .btn-pilih-layanan {
    background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 0.4rem 0.9rem;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    transition: all 0.2s ease;
  }

  .btn-pilih-layanan:hover {
    color: #ffffff;
    transform: translateX(2px);
    box-shadow: 0 4px 12px rgba(17, 153, 142, 0.25);
  }

  /* Form Pengajuan Section */
  .pengajuan-box {
    padding: 0 2.25rem 1.5rem;
  }

  .form-section-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
  }

  .form-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f766e;
    padding-bottom: 0.75rem;
    margin-bottom: 1.25rem;
    border-bottom: 1.5px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }

  .form-label {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.9rem;
    margin-bottom: 0.45rem;
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .form-control {
    height: 46px;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    border: 1.5px solid #cbd5e1;
    background-color: #ffffff;
  }

  textarea.form-control {
    height: auto;
    min-height: 100px;
    padding: 0.75rem 1rem;
  }

  input[type="file"].form-control {
    height: auto;
    padding: 0.55rem 0.85rem;
  }

  .form-select {
    height: 46px;
    border-radius: 10px;
    padding: 0.6rem 2.5rem 0.6rem 1rem;
    font-size: 0.95rem;
    border: 1.5px solid #cbd5e1;
    background-color: #ffffff;
    text-overflow: ellipsis;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #11998e;
    box-shadow: 0 0 0 0.22rem rgba(17, 153, 142, 0.14);
  }

  .btn-submit-surat {
    background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
    padding: 0.85rem 2.25rem;
    border-radius: 12px;
    border: none;
    box-shadow: 0 8px 20px rgba(17, 153, 142, 0.25);
    transition: all 0.3s ease;
  }

  .btn-submit-surat:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(17, 153, 142, 0.35);
    color: #fff;
  }

  .guest-login-banner {
    background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
    border: 1.5px dashed #11998e;
    border-radius: 16px;
    padding: 2.25rem 1.5rem;
    text-align: center;
  }

  @media (max-width: 768px) {
    .layanan-container,
    .pengajuan-box {
      padding: 0 1.25rem 1.25rem;
    }
    .section-title h2 {
      font-size: 1.65rem;
    }
  }
</style>

<!-- Hero Section -->
<div class="hero-section">
  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center">
      <div class="col-lg-9">
        <h1 class="display-5 fw-bold mb-3" data-aos="fade-right">
          <i class="ti ti-service me-2"></i>Layanan Umum Desa
        </h1>
        <p class="lead mb-0" data-aos="fade-right" data-aos-delay="100" style="font-size: 1.1rem; opacity: 0.95;">
          Informasi lengkap persyaratan administrasi dan surat-menyurat {{ $nm_desa ?? 'Desa Kertamukti' }}.
          Pilih jenis layanan yang Anda butuhkan dan ajukan pembuatan surat secara online.
        </p>
      </div>
    </div>
  </div>
</div>

<div class="container">
  @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4 shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill fs-4 me-3"></i>
      <div>
        <strong>Berhasil!</strong><br>
        {{ session('success') }}
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session()->has('error'))
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center rounded-3 mb-4 shadow-sm" role="alert">
      <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
      <div>{{ session('error') }}</div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Bagian 1: Katalog Daftar Layanan & Persyaratan -->
  <div class="main-container" data-aos="fade-up">
    <div class="section-title">
      <h2><i class="ti ti-list-details me-2"></i>Daftar Jenis Layanan & Persyaratan</h2>
      <p class="section-subtitle">Klik pada jenis layanan untuk melihat persyaratan dan mengajukan permohonan surat</p>
    </div>

    @if($layanans->count() > 0)
      <div class="layanan-container">
        @foreach ($layanans as $layanan)
          <div class="service-card">
            <div class="accordion" id="accordionExample{{ $layanan->id }}">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapse{{ $layanan->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                          aria-controls="collapse{{ $layanan->id }}">
                    <div class="service-icon">
                      <i class="ti ti-file-text"></i>
                    </div>
                    <span>{{ $layanan->layanan }}</span>
                  </button>
                </h2>
                <div id="collapse{{ $layanan->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                     data-bs-parent="#accordionExample{{ $layanan->id }}">
                  <div class="accordion-body">
                    {!! $layanan->persyaratan !!}
                  </div>
                  <div class="service-footer">
                    <div class="service-meta">
                      <i class="ti ti-calendar"></i>
                      <span>{{ $layanan->updated_at?->format('d M Y') ?? 'Aktif' }}</span>
                    </div>
                    <a href="#form-pengajuan"
                       class="btn-pilih-layanan btn-ajukan-shortcut"
                       data-jenis="{{ $layanan->layanan }}">
                      <span>Ajukan Surat Ini</span>
                      <i class="ti ti-arrow-down"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-center py-4 px-3">
        <p class="text-muted mb-0">Belum ada daftar informasi layanan yang ditambahkan.</p>
      </div>
    @endif
  </div>

  <!-- Bagian 2: Formulir Pengajuan Surat Online oleh Warga -->
  <div id="form-pengajuan" class="main-container" data-aos="fade-up">
    <div class="section-title">
      <h2><i class="bi bi-envelope-paper-fill me-2"></i>Pengajuan Surat Layanan Umum</h2>
      <p class="section-subtitle">Ajukan pembuatan surat keterangan desa secara online dan pantau status persetujuannya</p>
    </div>

    <div class="pengajuan-box">
      @auth
        @if(auth()->user()->isAdmin())
          <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 rounded-3 mb-4">
            <div>
              <i class="bi bi-shield-check me-2"></i>
              <strong>Mode Administrator:</strong> Anda sedang login sebagai Admin Desa. Kelola permohonan surat warga yang masuk melalui Panel Admin.
            </div>
            <a href="/admin/permohonan-surat" class="btn btn-primary btn-sm fw-semibold rounded-3">
              Buka Permohonan Surat Masuk
            </a>
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Mohon periksa kembali isian pengajuan surat Anda:</div>
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <form action="{{ url('/layanan/ajukan') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <!-- 1. Identitas Pemohon -->
          <div class="form-section-box">
            <div class="form-section-title">
              <i class="bi bi-person-vcard-fill"></i>
              <span>1. Identitas Warga Pemohon</span>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="nama" class="form-label">Nama Lengkap (Sesuai KTP) <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('nama') is-invalid @enderror"
                       id="nama"
                       name="nama"
                       value="{{ old('nama', auth()->user()->name) }}"
                       placeholder="Masukkan nama lengkap"
                       required>
              </div>

              <div class="col-md-6">
                <label for="nik" class="form-label">NIK (16 Digit) <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('nik') is-invalid @enderror"
                       id="nik"
                       name="nik"
                       value="{{ old('nik', auth()->user()->nik) }}"
                       placeholder="Masukkan 16 digit NIK"
                       maxlength="16"
                       inputmode="numeric"
                       pattern="[0-9]{16}"
                       required>
              </div>
            </div>
          </div>

          <!-- 2. Alamat Pemohon -->
          <div class="form-section-box">
            <div class="form-section-title">
              <i class="bi bi-geo-alt-fill"></i>
              <span>2. Alamat Warga (RT, RW, Kepunduhan, Desa)</span>
            </div>

            <div class="row g-3">
              <div class="col-md-6 col-6">
                <label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('rt') is-invalid @enderror"
                       id="rt"
                       name="rt"
                       value="{{ old('rt', auth()->user()->rt) }}"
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
                       value="{{ old('rw', auth()->user()->rw) }}"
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
                  $selectedKepunduhan = old('kepunduhan', auth()->user()->kepunduhan);
                @endphp
                <select class="form-select @error('kepunduhan') is-invalid @enderror"
                        id="kepunduhan"
                        name="kepunduhan"
                        required>
                  <option value="" disabled {{ $selectedKepunduhan ? '' : 'selected' }}>-- Pilih Kepunduhan --</option>
                  @foreach ($kepunduhanList as $dusun)
                    <option value="{{ $dusun }}" {{ $selectedKepunduhan === $dusun ? 'selected' : '' }}>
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
                       value="{{ old('desa', auth()->user()->desa ?: ($nm_desa ?? 'Desa Kertamukti')) }}"
                       placeholder="Nama Desa"
                       required>
              </div>
            </div>
          </div>

          <!-- 3. Detail Permohonan Surat -->
          <div class="form-section-box">
            <div class="form-section-title">
              <i class="bi bi-file-earmark-check-fill"></i>
              <span>3. Detail Permohonan Surat</span>
            </div>

            <div class="row g-3">
              <div class="col-md-12">
                <label for="jenis_surat" class="form-label">Pilih Jenis Layanan Surat <span class="text-danger">*</span></label>
                @php
                  $daftarJenisSurat = $layanans->pluck('layanan')->filter()->values()->all();
                  $defaultJenis = [
                    'SKTM'     => 'Surat Keterangan Tidak Mampu (SKTM)',
                    'Domisili' => 'Surat Keterangan Domisili',
                    'SKU'      => 'Surat Keterangan Usaha (SKU)',
                    'SKCK'     => 'Surat Pengantar SKCK',
                  ];
                  foreach ($defaultJenis as $keyword => $labelDefault) {
                    $alreadyExists = false;
                    foreach ($daftarJenisSurat as $existing) {
                      if (stripos($existing, $keyword) !== false) {
                        $alreadyExists = true;
                        break;
                      }
                    }
                    if (!$alreadyExists) {
                      $daftarJenisSurat[] = $labelDefault;
                    }
                  }
                @endphp
                <select class="form-select @error('jenis_surat') is-invalid @enderror"
                        id="jenis_surat"
                        name="jenis_surat"
                        required>
                  <option value="" disabled {{ old('jenis_surat') ? '' : 'selected' }}>-- Pilih Jenis Layanan Surat --</option>
                  @foreach ($daftarJenisSurat as $jenisLabel)
                    <option value="{{ $jenisLabel }}" {{ old('jenis_surat') === $jenisLabel ? 'selected' : '' }}>
                      {{ $jenisLabel }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-12">
                <label for="keperluan" class="form-label">Keperluan / Keterangan Pembuatan Surat <span class="text-danger">*</span></label>
                <textarea class="form-control @error('keperluan') is-invalid @enderror"
                          id="keperluan"
                          name="keperluan"
                          rows="3"
                          placeholder="Contoh: Untuk persyaratan pengajuan beasiswa sekolah / keperluan administrasi bank..."
                          required>{{ old('keperluan') }}</textarea>
              </div>

              <div class="col-12">
                <label for="lampiran" class="form-label">Upload Berkas Persyaratan / Pengantar <span class="text-muted fw-normal">(Opsional)</span></label>
                <input type="file"
                       class="form-control @error('lampiran') is-invalid @enderror"
                       id="lampiran"
                       name="lampiran"
                       accept=".jpg,.jpeg,.png,.webp,.pdf">
                <small class="text-muted d-block mt-1">
                  <i class="bi bi-info-circle me-1"></i>Unggah foto/PDF KTP, KK, atau Surat Pengantar RT/RW jika diperlukan (Maks. 5 MB).
                </small>
              </div>
            </div>
          </div>

          <div class="d-grid d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-submit-surat">
              <i class="bi bi-send-fill me-2"></i>Kirim Permohonan Surat
            </button>
          </div>
        </form>
      @else
        <div class="guest-login-banner">
          <i class="bi bi-person-lock fs-1 d-block mb-2" style="color: #11998e;"></i>
          <h4 class="fw-bold text-dark mb-2">Silakan Masuk ke Akun Warga untuk Mengajukan Surat</h4>
          <p class="text-muted mb-4 mx-auto" style="max-width: 620px;">
            Dengan menggunakan Akun Warga, data identitas Anda terisi otomatis dan Anda akan langsung menerima <strong>Notifikasi</strong> serta tombol <strong>Download File Surat Resmi</strong> begitu permohonan Anda di-ACC oleh Admin Desa.
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-submit-surat">
              <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun Warga
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-success fw-bold px-4 py-2 rounded-3 d-inline-flex align-items-center">
              <i class="bi bi-person-plus-fill me-2"></i>Daftar Akun Warga Baru
            </a>
          </div>
        </div>
      @endauth
    </div>
  </div>

  @auth
    <!-- Bagian 3: Riwayat, Notifikasi & Download Surat Saya -->
    <div id="riwayat-pengajuan" class="main-container" data-aos="fade-up">
      <div class="section-title">
        <h2><i class="bi bi-bell-fill me-2"></i>Status & Riwayat Pengajuan Surat Saya</h2>
        <p class="section-subtitle">Pantau status persetujuan pengajuan surat Anda dan unduh surat resmi setelah di-ACC oleh Admin Desa</p>
      </div>

      <div class="pengajuan-box">
        @php
          $unreadItems = $riwayatPermohonan->filter(fn($r) => in_array($r->status, ['diterima', 'ditolak']) && !$r->notif_read);
        @endphp

        @if ($unreadItems->count() > 0)
          <div class="mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
              <h6 class="fw-bold text-success mb-0">
                <i class="bi bi-bell-fill me-1"></i>Notifikasi Terbaru ({{ $unreadItems->count() }})
              </h6>
              <form action="{{ route('layanan.notif.read') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-3">
                  <i class="bi bi-check2-all me-1"></i>Tandai Semua Sudah Dibaca
                </button>
              </form>
            </div>

            @foreach ($unreadItems as $notif)
              @if ($notif->status === 'diterima')
                <div class="alert alert-success d-flex flex-wrap align-items-center justify-content-between gap-3 rounded-3 shadow-sm mb-2">
                  <div>
                    <div class="fw-bold">
                      <i class="bi bi-check-circle-fill me-1"></i>Pengajuan {{ $notif->jenis_surat }} Anda telah DISETUJUI (ACC)!
                    </div>
                    <div class="small mt-1">
                      <strong>Nomor Surat:</strong> {{ $notif->nomor_surat }}
                      @if($notif->catatan_admin)
                        &mdash; {{ $notif->catatan_admin }}
                      @endif
                    </div>
                  </div>
                  <a href="{{ route('layanan.surat.download', $notif->id) }}?autodownload=1"
                     target="_blank"
                     class="btn btn-success fw-bold btn-sm px-3 py-2 rounded-3">
                    <i class="bi bi-download me-1"></i>Download File Surat (PDF)
                  </a>
                </div>
              @else
                <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-3 rounded-3 shadow-sm mb-2">
                  <div>
                    <div class="fw-bold">
                      <i class="bi bi-x-circle-fill me-1"></i>Pengajuan {{ $notif->jenis_surat }} Anda DITOLAK.
                    </div>
                    <div class="small mt-1">
                      <strong>Alasan / Catatan Admin:</strong> {{ $notif->catatan_admin }}
                    </div>
                  </div>
                  <a href="#form-pengajuan" class="btn btn-outline-danger fw-semibold btn-sm px-3 py-2 rounded-3">
                    Ajukan Ulang
                  </a>
                </div>
              @endif
            @endforeach
          </div>
        @endif

        @if ($riwayatPermohonan->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover align-middle border rounded-3 overflow-hidden">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Jenis Surat & Keperluan</th>
                  <th>Status & Nomor Surat</th>
                  <th>Catatan Admin</th>
                  <th class="text-center">File Surat</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($riwayatPermohonan as $item)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-nowrap">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                    <td>
                      <div class="fw-bold text-dark">{{ $item->jenis_surat }}</div>
                      <small class="text-muted">Keperluan: {{ $item->keperluan }}</small>
                    </td>
                    <td>
                      @if ($item->status === 'menunggu')
                        <span class="badge bg-warning text-dark px-2 py-1">
                          <i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi
                        </span>
                      @elseif ($item->status === 'diterima')
                        <span class="badge bg-success px-2 py-1 mb-1">
                          <i class="bi bi-check-circle me-1"></i>Disetujui (ACC)
                        </span>
                        <div class="small fw-semibold text-dark">No: {{ $item->nomor_surat }}</div>
                      @else
                        <span class="badge bg-danger px-2 py-1">
                          <i class="bi bi-x-circle me-1"></i>Ditolak
                        </span>
                      @endif
                    </td>
                    <td>
                      <span class="small {{ $item->status === 'ditolak' ? 'text-danger fw-semibold' : 'text-muted' }}">
                        {{ $item->catatan_admin ?: '-' }}
                      </span>
                    </td>
                    <td class="text-center">
                      @if ($item->status === 'diterima')
                        <div class="d-flex flex-wrap justify-content-center gap-1">
                          <a href="{{ route('layanan.surat.download', $item->id) }}?autodownload=1"
                             target="_blank"
                             class="btn btn-success btn-sm fw-semibold rounded-3">
                            <i class="bi bi-download me-1"></i>Download PDF
                          </a>
                          <a href="{{ route('layanan.surat.download', $item->id) }}"
                             target="_blank"
                             class="btn btn-outline-success btn-sm fw-semibold rounded-3"
                             title="Lihat & Cetak Surat">
                            <i class="bi bi-eye"></i>
                          </a>
                        </div>
                      @elseif ($item->status === 'menunggu')
                        <span class="text-muted small">Sedang diproses</span>
                      @else
                        <a href="#form-pengajuan" class="btn btn-outline-danger btn-sm rounded-3">Ajukan Ulang</a>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="text-center py-4 bg-light rounded-3 border">
            <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
            <p class="text-muted mb-0">Anda belum memiliki riwayat pengajuan surat. Silakan ajukan permohonan surat melalui formulir di atas.</p>
          </div>
        @endif
      </div>
    </div>
  @endauth
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const shortcuts = document.querySelectorAll('.btn-ajukan-shortcut');
  const selectJenis = document.getElementById('jenis_surat');

  shortcuts.forEach(btn => {
    btn.addEventListener('click', function() {
      const jenis = this.getAttribute('data-jenis');
      if (selectJenis && jenis) {
        for (let i = 0; i < selectJenis.options.length; i++) {
          if (selectJenis.options[i].value === jenis) {
            selectJenis.selectedIndex = i;
            break;
          }
        }
      }
    });
  });
});
</script>
@endpush
