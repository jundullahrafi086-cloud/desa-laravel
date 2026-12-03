@extends('admin.layouts.main')

@section('content')
<style>
  .surat-preview-paper {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    padding: 2.25rem 2.5rem;
    font-family: "Times New Roman", Times, serif;
    color: #000000;
    line-height: 1.5;
    border-radius: 6px;
  }

  .kop-header {
    display: flex;
    align-items: center;
    border-bottom: 3px double #000000;
    padding-bottom: 12px;
    margin-bottom: 18px;
    gap: 16px;
  }

  .kop-logo {
    width: 78px;
    height: 78px;
    object-fit: contain;
    flex-shrink: 0;
  }

  .kop-text {
    flex: 1;
    text-align: center;
  }

  .kop-text .kop-kab {
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
    letter-spacing: 0.5px;
  }

  .kop-text .kop-kec {
    font-size: 15px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
  }

  .kop-text .kop-desa {
    font-size: 19px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 2px 0;
    letter-spacing: 1px;
  }

  .kop-text .kop-alamat {
    font-size: 12px;
    font-style: italic;
    margin: 0;
  }

  .surat-title-block {
    text-align: center;
    margin-bottom: 18px;
  }

  .surat-title-block h4 {
    font-family: "Times New Roman", Times, serif;
    font-size: 16px;
    font-weight: bold;
    text-decoration: underline;
    text-transform: uppercase;
    margin: 0 0 2px;
    color: #000;
  }

  .surat-title-block p {
    font-size: 14px;
    margin: 0;
  }

  .surat-body-text {
    font-size: 14px;
    text-align: justify;
    margin-bottom: 12px;
  }

  .surat-biodata-table {
    width: 100%;
    font-size: 14px;
    margin: 10px 0 14px 20px;
  }

  .surat-biodata-table td {
    padding: 3px 6px;
    vertical-align: top;
  }

  .surat-ttd-block {
    margin-top: 24px;
    display: flex;
    justify-content: flex-end;
  }

  .surat-ttd-box {
    width: 240px;
    text-align: center;
    font-size: 14px;
  }

  .ttd-img-preview {
    max-height: 70px;
    object-fit: contain;
    margin: 6px auto;
    display: block;
  }
</style>

<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="card shadow-sm border-0 bg-primary text-white">
      <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <h5 class="fw-semibold text-white mb-1">Pengaturan Format & Kop Surat Desa</h5>
          <small class="text-white-50">
            Atur logo, teks kop surat, alamat kantor, serta pejabat penandatangan. Setiap jenis surat akan otomatis menggunakan format ini dan hanya dibedakan oleh <strong>Jenis Surat</strong> serta <strong>Nomor Surat</strong>.
          </small>
        </div>
        <a href="/admin/layanan" class="btn btn-warning btn-sm fw-semibold">
          <i class="ti ti-list me-1"></i>Kelola Jenis Layanan
        </a>
      </div>
    </div>
  </div>

  @if (session()->has('success'))
    <div class="col-lg-12">
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  @endif

  <!-- Kolom Kiri: Form Pengaturan -->
  <div class="col-lg-5 d-flex align-items-stretch">
    <div class="card shadow-lg w-100">
      <div class="card-header bg-light">
        <h6 class="fw-bold mb-0 text-dark"><i class="ti ti-settings me-1"></i>Form Konfigurasi Surat</h6>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.pengaturan-surat.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="logo_kop" class="form-label fw-semibold">Foto Logo Kop Surat (Opsional)</label>
            <input type="file" class="form-control @error('logo_kop') is-invalid @enderror" id="logo_kop" name="logo_kop" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted d-block mt-1">Jika dikosongkan, otomatis mengikuti <strong>Logo Identitas Situs</strong> yang aktif saat ini.</small>
            @if($setting->logo_kop && str_starts_with($setting->logo_kop, 'img-kop-surat/'))
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" value="1" id="reset_logo_kop" name="reset_logo_kop">
                <label class="form-check-label text-primary small" for="reset_logo_kop">
                  Reset & gunakan Logo Identitas Situs secara otomatis
                </label>
              </div>
            @endif
            @error('logo_kop')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="pemerintah_kabupaten" class="form-label fw-semibold">Baris 1 Kop (Pemerintah Kabupaten) <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('pemerintah_kabupaten') is-invalid @enderror" id="pemerintah_kabupaten" name="pemerintah_kabupaten" value="{{ old('pemerintah_kabupaten', $setting->pemerintah_kabupaten) }}" required>
            @error('pemerintah_kabupaten')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="kecamatan" class="form-label fw-semibold">Baris 2 Kop (Kecamatan) <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $setting->kecamatan) }}" required>
            @error('kecamatan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="nama_desa" class="form-label fw-semibold">Baris 3 Kop (Nama Desa) <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama_desa') is-invalid @enderror" id="nama_desa" name="nama_desa" value="{{ old('nama_desa', $setting->nama_desa) }}" required>
            @error('nama_desa')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="alamat_kop" class="form-label fw-semibold">Alamat Lengkap pada Kop Surat <span class="text-danger">*</span></label>
            <textarea class="form-control @error('alamat_kop') is-invalid @enderror" id="alamat_kop" name="alamat_kop" rows="2" required>{{ old('alamat_kop', $setting->alamat_kop) }}</textarea>
            @error('alamat_kop')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <hr>

          <div class="mb-3">
            <label for="paragraf_pembuka" class="form-label fw-semibold">Paragraf Pembuka Surat <span class="text-danger">*</span></label>
            <textarea class="form-control @error('paragraf_pembuka') is-invalid @enderror" id="paragraf_pembuka" name="paragraf_pembuka" rows="3" required>{{ old('paragraf_pembuka', $setting->paragraf_pembuka) }}</textarea>
            @error('paragraf_pembuka')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="paragraf_penutup" class="form-label fw-semibold">Paragraf Penutup Surat <span class="text-danger">*</span></label>
            <textarea class="form-control @error('paragraf_penutup') is-invalid @enderror" id="paragraf_penutup" name="paragraf_penutup" rows="2" required>{{ old('paragraf_penutup', $setting->paragraf_penutup) }}</textarea>
            @error('paragraf_penutup')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <hr>

          <div class="row g-2 mb-3">
            <div class="col-md-5">
              <label for="tempat_surat" class="form-label fw-semibold">Tempat Surat <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('tempat_surat') is-invalid @enderror" id="tempat_surat" name="tempat_surat" value="{{ old('tempat_surat', $setting->tempat_surat) }}" required>
            </div>
            <div class="col-md-7">
              <label for="jabatan_penandatangan" class="form-label fw-semibold">Jabatan Penandatangan <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('jabatan_penandatangan') is-invalid @enderror" id="jabatan_penandatangan" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $setting->jabatan_penandatangan) }}" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="nama_penandatangan" class="form-label fw-semibold">Nama Pejabat Penandatangan <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama_penandatangan') is-invalid @enderror" id="nama_penandatangan" name="nama_penandatangan" value="{{ old('nama_penandatangan', $setting->nama_penandatangan) }}" required>
            @error('nama_penandatangan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="ttd_stempel" class="form-label fw-semibold">Gambar Tanda Tangan / Stempel (Opsional)</label>
            <input type="file" class="form-control @error('ttd_stempel') is-invalid @enderror" id="ttd_stempel" name="ttd_stempel" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted d-block mt-1">Jika diunggah, file surat yang diunduh warga akan langsung memuat tanda tangan/stempel ini.</small>
            @if($setting->ttd_stempel)
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" value="1" id="hapus_ttd" name="hapus_ttd">
                <label class="form-check-label text-danger small" for="hapus_ttd">
                  Hapus gambar tanda tangan/stempel saat ini (kosongkan ruang TTD)
                </label>
              </div>
            @endif
          </div>

          <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
            <i class="ti ti-device-floppy me-1"></i>Simpan Format & Kop Surat
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Live Preview Kertas Surat -->
  <div class="col-lg-7 d-flex align-items-stretch">
    <div class="card shadow-lg w-100 bg-light">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-white"><i class="ti ti-eye me-1"></i>Live Preview Format Surat Resmi</h6>
        <span class="badge bg-warning text-dark">Otomatis Menyesuaikan Jenis & Nomor Surat</span>
      </div>
      <div class="card-body p-3 p-md-4">
        <div class="surat-preview-paper">
          <!-- KOP SURAT -->
          <div class="kop-header">
            <img id="preview_logo"
                 src="{{ $setting->resolvedLogoUrl() }}"
                 alt="Logo Kop"
                 class="kop-logo">
            <div class="kop-text">
              <p class="kop-kab" id="preview_kab">{{ $setting->pemerintah_kabupaten }}</p>
              <p class="kop-kec" id="preview_kec">{{ $setting->kecamatan }}</p>
              <p class="kop-desa" id="preview_desa">{{ $setting->nama_desa }}</p>
              <p class="kop-alamat" id="preview_alamat">{{ $setting->alamat_kop }}</p>
            </div>
          </div>

          <!-- JUDUL JENIS SURAT & NOMOR SURAT -->
          <div class="surat-title-block">
            <h4>[JENIS LAYANAN SURAT YANG DIAJUKAN WARGA]</h4>
            <p>Nomor: <span class="text-primary fw-bold">[Nomor Surat Diinput Admin Saat ACC]</span></p>
          </div>

          <!-- PARAGRAF PEMBUKA -->
          <p class="surat-body-text" id="preview_pembuka">
            {{ $setting->paragraf_pembuka }}
          </p>

          <!-- BIODATA WARGA -->
          <table class="surat-biodata-table">
            <tr>
              <td style="width: 160px;">Nama Lengkap</td>
              <td style="width: 15px;">:</td>
              <td><strong>[Nama Warga Pemohon]</strong></td>
            </tr>
            <tr>
              <td>NIK</td>
              <td>:</td>
              <td>[16 Digit NIK Warga]</td>
            </tr>
            <tr>
              <td>Alamat</td>
              <td>:</td>
              <td>RT [001] / RW [001], Kepunduhan [Nama Kepunduhan], [Nama Desa]</td>
            </tr>
            <tr>
              <td>Jenis Layanan / Surat</td>
              <td>:</td>
              <td>[Jenis Layanan Surat]</td>
            </tr>
            <tr>
              <td>Keperluan / Keterangan</td>
              <td>:</td>
              <td>[Keperluan yang Diisi Warga Saat Mengajukan]</td>
            </tr>
          </table>

          <!-- PARAGRAF PENUTUP -->
          <p class="surat-body-text" id="preview_penutup">
            {{ $setting->paragraf_penutup }}
          </p>

          <!-- TANDA TANGAN -->
          <div class="surat-ttd-block">
            <div class="surat-ttd-box">
              <p class="mb-1"><span id="preview_tempat">{{ $setting->tempat_surat }}</span>, {{ now()->translatedFormat('d F Y') }}</p>
              <p class="mb-2" id="preview_jabatan">{{ $setting->jabatan_penandatangan }}</p>

              <div id="preview_ttd_wrapper" style="min-height: 70px; display: flex; align-items: center; justify-content: center;">
                @if($setting->ttd_stempel)
                  <img id="preview_ttd_img" src="{{ asset('storage/' . $setting->ttd_stempel) }}" alt="TTD" class="ttd-img-preview">
                @else
                  <img id="preview_ttd_img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="TTD" class="ttd-img-preview d-none">
                @endif
              </div>

              <p class="fw-bold text-decoration-underline mb-0" id="preview_nama_pejabat">{{ $setting->nama_penandatangan }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mapText = [
      ['pemerintah_kabupaten', 'preview_kab'],
      ['kecamatan', 'preview_kec'],
      ['nama_desa', 'preview_desa'],
      ['alamat_kop', 'preview_alamat'],
      ['paragraf_pembuka', 'preview_pembuka'],
      ['paragraf_penutup', 'preview_penutup'],
      ['tempat_surat', 'preview_tempat'],
      ['jabatan_penandatangan', 'preview_jabatan'],
      ['nama_penandatangan', 'preview_nama_pejabat'],
    ];

    mapText.forEach(([inputId, previewId]) => {
      const inputEl = document.getElementById(inputId);
      const previewEl = document.getElementById(previewId);
      if (inputEl && previewEl) {
        inputEl.addEventListener('input', function () {
          previewEl.textContent = this.value;
        });
      }
    });

    const logoInput = document.getElementById('logo_kop');
    const logoPreview = document.getElementById('preview_logo');
    if (logoInput && logoPreview) {
      logoInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          logoPreview.src = URL.createObjectURL(this.files[0]);
        }
      });
    }

    const ttdInput = document.getElementById('ttd_stempel');
    const ttdPreview = document.getElementById('preview_ttd_img');
    if (ttdInput && ttdPreview) {
      ttdInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          ttdPreview.src = URL.createObjectURL(this.files[0]);
          ttdPreview.classList.remove('d-none');
        }
      });
    }
  });
</script>
@endsection
