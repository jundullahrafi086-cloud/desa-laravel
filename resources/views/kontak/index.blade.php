@extends('layouts.main')

@section('content')
<style>
  /* Hero Section */
  .pengaduan-hero {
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

  .pengaduan-hero::before {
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

  .pengaduan-wrapper {
    margin-bottom: 4rem;
    position: relative;
    z-index: 2;
  }

  /* Card Base (Seragam untuk Form & Info Samping) */
  .pengaduan-card,
  .info-side-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
    border: 1px solid #e2e8f0;
    position: relative;
    overflow: hidden;
  }

  .pengaduan-card::before,
  .info-side-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
  }

  .card-top-header {
    padding: 1.75rem 2.25rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .card-top-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(17, 153, 142, 0.12) 0%, rgba(56, 239, 125, 0.18) 100%);
    color: #11998e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
  }

  .card-top-header h3 {
    margin: 0 0 0.2rem;
    font-size: 1.35rem;
    font-weight: 700;
    color: #0f172a;
  }

  .card-top-header p {
    margin: 0;
    font-size: 0.9rem;
    color: #64748b;
  }

  .pengaduan-card-body {
    padding: 2rem 2.25rem 2.25rem;
  }

  .info-side-body {
    padding: 1.75rem 1.75rem 2rem;
  }

  /* Section Divider di dalam Form */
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

  .form-section-title i {
    font-size: 1.15rem;
    color: #11998e;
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
    color: #1e293b;
    transition: all 0.2s ease;
  }

  textarea.form-control {
    height: auto;
    min-height: 110px;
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
    color: #1e293b;
    transition: all 0.2s ease;
    text-overflow: ellipsis;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #11998e;
    background-color: #ffffff;
    box-shadow: 0 0 0 0.22rem rgba(17, 153, 142, 0.14);
  }

  .btn-submit-pengaduan {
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

  .btn-submit-pengaduan:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(17, 153, 142, 0.35);
    color: #fff;
  }

  .info-item {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    padding: 1rem 1.1rem;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    margin-bottom: 1rem;
    transition: all 0.2s ease;
  }

  .info-item:hover {
    border-color: rgba(17, 153, 142, 0.35);
    background: #f0fdf4;
  }

  .info-item i {
    font-size: 1.4rem;
    color: #11998e;
    background: #ffffff;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 8px rgba(17, 153, 142, 0.12);
    flex-shrink: 0;
  }

  .info-item h5 {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.2rem;
  }

  .info-item p {
    font-size: 0.88rem;
    color: #475569;
    margin: 0;
    line-height: 1.5;
    word-break: break-word;
  }

  .privacy-badge {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-left: 4px solid #11998e;
    padding: 0.95rem 1.25rem;
    border-radius: 10px;
    color: #065f46;
    font-size: 0.88rem;
    line-height: 1.5;
  }

  @media (max-width: 768px) {
    .pengaduan-hero {
      padding: 2.5rem 0;
      margin-top: -10px;
      margin-bottom: 1.75rem;
    }
    .card-top-header {
      padding: 1.25rem 1.25rem 1rem;
    }
    .pengaduan-card-body,
    .info-side-body {
      padding: 1.25rem;
    }
    .form-section-box {
      padding: 1.15rem;
    }
  }
</style>

<!-- Hero Section -->
<div class="pengaduan-hero">
  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center">
      <div class="col-lg-9">
        <h1 class="display-5 fw-bold mb-3" data-aos="fade-right">
          <i class="bi bi-megaphone-fill me-2"></i>Layanan Pengaduan Warga
        </h1>
        <p class="lead mb-0" data-aos="fade-right" data-aos-delay="100" style="font-size: 1.1rem; opacity: 0.95;">
          Sampaikan aspirasi, keluhan, atau laporan pengaduan Anda kepada Pemerintah {{ $nm_desa ?? 'Desa Kertamukti' }}.
          Data laporan Anda bersifat rahasia dan langsung tercatat di database desa untuk ditindaklanjuti.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Form & Info Section -->
<div class="container pengaduan-wrapper" data-aos="fade-up">
  <div class="row g-4 align-items-start">
    <!-- Kolom Form Pengaduan -->
    <div class="col-lg-8">
      <div class="pengaduan-card">
        <div class="card-top-header">
          <div class="card-top-icon">
            <i class="bi bi-file-earmark-text-fill"></i>
          </div>
          <div>
            <h3>Formulir Pengaduan Masyarakat</h3>
            <p>Silakan lengkapi identitas diri dan detail pengaduan di bawah ini</p>
          </div>
        </div>

        <div class="pengaduan-card-body">
          @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 mb-4" role="alert">
              <i class="bi bi-check-circle-fill fs-4 me-3"></i>
              <div>
                <strong>Berhasil Dikirim!</strong><br>
                {{ session('success') }}
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
              <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Mohon periksa kembali isian formulir Anda:</div>
              <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Bagian 1: Identitas Warga -->
            <div class="form-section-box">
              <div class="form-section-title">
                <i class="bi bi-person-vcard-fill"></i>
                <span>1. Identitas Warga yang Mengadu</span>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                  <input type="text"
                         class="form-control @error('nama') is-invalid @enderror"
                         id="nama"
                         name="nama"
                         value="{{ old('nama') }}"
                         placeholder="Nama lengkap sesuai KTP"
                         required>
                  @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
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
                  @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <!-- Bagian 2: Alamat Warga (RT, RW, Kepunduhan, Desa) -->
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
                         value="{{ old('rt') }}"
                         placeholder="Contoh: 001"
                         maxlength="10"
                         required>
                  @error('rt')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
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
                  @error('rw')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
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
                  @error('kepunduhan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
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
                  @error('desa')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <!-- Bagian 3: Detail & Bukti Pengaduan -->
            <div class="form-section-box">
              <div class="form-section-title">
                <i class="bi bi-chat-left-dots-fill"></i>
                <span>3. Detail Layanan Pengaduan</span>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="jenis_pengaduan" class="form-label">Jenis Pengaduan <span class="text-danger">*</span></label>
                  @php
                    $jenisList = [
                      'Infrastruktur & Pembangunan Desa',
                      'Pelayanan Administrasi & Kependudukan',
                      'Sosial & Bantuan Masyarakat',
                      'Keamanan & Ketertiban Lingkungan',
                      'Kesehatan, Kebersihan & Lingkungan',
                      'Pertanian, Perkebunan & UMKM',
                      'Lainnya',
                    ];
                  @endphp
                  <select class="form-select @error('jenis_pengaduan') is-invalid @enderror"
                          id="jenis_pengaduan"
                          name="jenis_pengaduan"
                          required>
                    <option value="" disabled {{ old('jenis_pengaduan') ? '' : 'selected' }}>-- Pilih Jenis Pengaduan --</option>
                    @foreach ($jenisList as $jenis)
                      <option value="{{ $jenis }}" {{ old('jenis_pengaduan') === $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                      </option>
                    @endforeach
                  </select>
                  @error('jenis_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="ditujukan_ke" class="form-label">Ditujukan Ke <span class="text-danger">*</span></label>
                  @php
                    $tujuanList = [
                      'Kepala Desa',
                      'Sekretaris Desa',
                      'Kasi Pemerintahan',
                      'Kasi Pelayanan',
                      'Kasi Kesejahteraan',
                      'Kaur TU & Umum',
                      'Kaur Keuangan',
                      'Kaur Perencanaan',
                      'Kepala Dusun / Kepunduhan',
                      'BPD (Badan Permusyawaratan Desa)',
                      'Ketua RT / RW',
                      'Satlinmas Desa',
                      'Perangkat Desa Lainnya',
                    ];
                  @endphp
                  <select class="form-select @error('ditujukan_ke') is-invalid @enderror"
                          id="ditujukan_ke"
                          name="ditujukan_ke"
                          required>
                    <option value="" disabled {{ old('ditujukan_ke') ? '' : 'selected' }}>-- Pilih Tujuan Pengaduan --</option>
                    @foreach ($tujuanList as $tujuan)
                      <option value="{{ $tujuan }}" {{ old('ditujukan_ke') === $tujuan ? 'selected' : '' }}>
                        {{ $tujuan }}
                      </option>
                    @endforeach
                  </select>
                  @error('ditujukan_ke')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <label for="isi_pengaduan" class="form-label">Uraian / Keterangan Pengaduan <span class="text-muted fw-normal">(Opsional)</span></label>
                  <textarea class="form-control @error('isi_pengaduan') is-invalid @enderror"
                            id="isi_pengaduan"
                            name="isi_pengaduan"
                            rows="4"
                            placeholder="Tuliskan penjelasan atau kronologi pengaduan Anda secara singkat dan jelas...">{{ old('isi_pengaduan') }}</textarea>
                  @error('isi_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <label for="bukti_pengaduan" class="form-label">Upload Bukti Pengaduan <span class="text-muted fw-normal">(Opsional)</span></label>
                  <input type="file"
                         class="form-control @error('bukti_pengaduan') is-invalid @enderror"
                         id="bukti_pengaduan"
                         name="bukti_pengaduan"
                         accept=".jpg,.jpeg,.png,.webp,.pdf">
                  <small class="text-muted d-block mt-1">
                    <i class="bi bi-info-circle me-1"></i>Dapat berupa foto atau dokumen pendukung (Format: JPG, PNG, WEBP, atau PDF, maks. 5 MB).
                  </small>
                  @error('bukti_pengaduan')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="privacy-badge mb-4">
              <i class="bi bi-shield-lock-fill me-2"></i>
              <strong>Privasi Terjamin:</strong> Data identitas dan laporan pengaduan Anda hanya masuk ke sistem database Pemerintah Desa dan tidak ditampilkan secara publik di halaman website.
            </div>

            <div class="d-grid d-md-flex justify-content-md-end">
              <button type="submit" class="btn btn-submit-pengaduan">
                <i class="bi bi-send-fill me-2"></i>Kirim Pengaduan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Kolom Informasi Pengaduan via Email & WhatsApp Kantor -->
    <div class="col-lg-4">
      <div class="info-side-card">
        <div class="card-top-header">
          <div class="card-top-icon">
            <i class="bi bi-headset"></i>
          </div>
          <div>
            <h3>Kanal Pengaduan Kantor</h3>
            <p>Email & WhatsApp Resmi Kantor Desa</p>
          </div>
        </div>

        <div class="info-side-body">
          <p class="text-muted small mb-3">
            Selain mengisi formulir di samping, Anda juga dapat menyampaikan pengaduan secara langsung melalui <strong>Email Resmi</strong> atau <strong>WhatsApp Kantor {{ $nm_desa ?? 'Desa Kertamukti' }}</strong>:
          </p>

          @if($kontak)
            @php
              $cleanWa = preg_replace('/[^0-9]/', '', ltrim($kontak->no_hp, '0'));
              $waUrl = 'https://wa.me/62' . $cleanWa . '?text=' . urlencode('Assalamu\'alaikum Pemerintah ' . ($nm_desa ?? 'Desa Kertamukti') . ', saya ingin menyampaikan pengaduan warga:');
              $mailUrl = 'mailto:' . $kontak->email . '?subject=' . rawurlencode('Pengaduan Warga - ' . ($nm_desa ?? 'Desa Kertamukti'));
            @endphp

            <div class="d-grid gap-2 mb-3">
              <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-semibold py-2 rounded-3 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-whatsapp fs-5"></i>
                <span>Hubungi WhatsApp Kantor Desa</span>
              </a>
              <a href="{{ $mailUrl }}" class="btn btn-outline-success fw-semibold py-2 rounded-3 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-envelope-paper-fill fs-5"></i>
                <span>Kirim Email Pengaduan</span>
              </a>
            </div>

            <div class="info-item">
              <i class="bx bx-phone-call"></i>
              <div>
                <h5>WhatsApp / Telepon Kantor</h5>
                <p>+62 {{ ltrim($kontak->no_hp, '0') }}</p>
              </div>
            </div>

            <div class="info-item">
              <i class="bx bx-envelope"></i>
              <div>
                <h5>Email Kantor Desa</h5>
                <p>{{ $kontak->email }}</p>
              </div>
            </div>

            <div class="info-item">
              <i class="bx bx-map"></i>
              <div>
                <h5>Alamat Kantor Desa</h5>
                <p>{{ $kontak->lokasi }}</p>
              </div>
            </div>

            <div class="mt-3">
              <iframe width="100%"
                      height="210"
                      style="border-radius: 12px; border: 1px solid #e2e8f0; display: block;"
                      frameborder="0"
                      scrolling="no"
                      marginheight="0"
                      marginwidth="0"
                      src="https://maps.google.com/maps?width=520&amp;height=210&amp;hl=id&amp;q={{ urlencode($kontak->lokasi) }}&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
