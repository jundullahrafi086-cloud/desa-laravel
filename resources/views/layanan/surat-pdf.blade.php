<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $permohonan->jenis_surat }} - {{ $permohonan->nama }}</title>
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #e2e8f0;
      margin: 0;
      padding: 0;
      font-family: "Times New Roman", Times, serif;
      color: #000000;
    }

    .toolbar-surat {
      background: linear-gradient(135deg, #11998e 0%, #2dd06e 100%);
      color: #ffffff;
      padding: 14px 24px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
      font-family: "Open Sans", system-ui, -apple-system, sans-serif;
    }

    .toolbar-surat h6 {
      margin: 0;
      font-weight: 700;
      font-size: 1rem;
    }

    .sheet-container {
      padding: 28px 16px 48px;
      display: flex;
      justify-content: center;
    }

    .surat-a4 {
      width: 210mm;
      min-height: 278mm;
      background: #ffffff;
      padding: 15mm 20mm;
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.18);
      box-sizing: border-box;
      color: #000000;
      line-height: 1.5;
    }

    .surat-a4.pdf-export-mode {
      width: 210mm !important;
      min-height: auto !important;
      padding: 15mm 20mm !important;
      box-shadow: none !important;
    }

    .kop-header {
      display: flex;
      align-items: center;
      border-bottom: 3px double #000000;
      padding-bottom: 10px;
      margin-bottom: 16px;
      gap: 16px;
    }

    .kop-logo {
      width: 82px;
      height: 82px;
      object-fit: contain;
      flex-shrink: 0;
    }

    .kop-text {
      flex: 1;
      text-align: center;
    }

    .kop-text .kop-kab {
      font-size: 16pt;
      font-weight: bold;
      text-transform: uppercase;
      margin: 0;
      line-height: 1.25;
      letter-spacing: 0.4px;
    }

    .kop-text .kop-kec {
      font-size: 14pt;
      font-weight: bold;
      text-transform: uppercase;
      margin: 0;
      line-height: 1.25;
    }

    .kop-text .kop-desa {
      font-size: 18pt;
      font-weight: bold;
      text-transform: uppercase;
      margin: 2px 0 4px;
      line-height: 1.2;
      letter-spacing: 1px;
    }

    .kop-text .kop-alamat {
      font-size: 10pt;
      font-style: italic;
      margin: 0;
      line-height: 1.35;
    }

    .surat-title-block {
      text-align: center;
      margin: 14px 0 18px;
    }

    .surat-title-block h2 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14pt;
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      margin: 0 0 3px;
      color: #000000;
    }

    .surat-title-block p {
      font-size: 12pt;
      margin: 0;
    }

    .surat-paragraph {
      font-size: 12pt;
      text-align: justify;
      text-indent: 34px;
      margin-bottom: 12px;
    }

    .biodata-table {
      width: 100%;
      font-size: 11.5pt;
      margin: 8px 0 14px 20px;
      border-collapse: collapse;
    }

    .biodata-table td {
      padding: 3px 6px;
      vertical-align: top;
    }

    .domisili-points {
      font-size: 11.5pt;
      margin: 4px 0 14px 44px;
      padding-left: 16px;
    }

    .domisili-points li {
      margin-bottom: 3px;
    }

    .ttd-wrapper {
      margin-top: 26px;
      display: flex;
      justify-content: flex-end;
    }

    .ttd-box {
      width: 260px;
      text-align: center;
      font-size: 11.5pt;
    }

    .ttd-space {
      min-height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 4px 0;
    }

    .ttd-img {
      max-height: 72px;
      max-width: 180px;
      object-fit: contain;
    }

    .ttd-name {
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      margin: 0;
    }

    .ttd-nipd {
      font-size: 10.5pt;
      margin: 2px 0 0;
    }

    .surat-footer-note {
      margin-top: 24px;
      font-size: 10.5pt;
      font-style: italic;
      margin-bottom: 0;
    }

    @media print {
      body {
        background: #ffffff;
      }
      .no-print {
        display: none !important;
      }
      .sheet-container {
        padding: 0;
      }
      .surat-a4 {
        box-shadow: none;
        width: 100%;
        min-height: auto;
        padding: 15mm 18mm;
      }
      @page {
        size: A4 portrait;
        margin: 0;
      }
    }

    @media (max-width: 820px) {
      .surat-a4 {
        width: 100%;
        min-height: auto;
        padding: 20px;
      }
      .biodata-table {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Toolbar Aksi (Tidak ikut tercetak / diunduh) -->
  <div class="toolbar-surat no-print" data-html2canvas-ignore="true">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-file-earmark-check-fill fs-5"></i>
      <div>
        <h6>{{ $permohonan->jenis_surat }}</h6>
        <small style="opacity: 0.9;">Nomor Surat: {{ $permohonan->nomor_surat }}</small>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <button type="button" id="btnDownloadPdf" class="btn btn-warning fw-bold btn-sm px-3 py-2">
        <i class="bi bi-download me-1"></i>Download File PDF
      </button>
      <button type="button" onclick="window.print()" class="btn btn-light fw-bold btn-sm px-3 py-2 text-dark">
        <i class="bi bi-printer-fill me-1"></i>Cetak / Print A4
      </button>
      <a href="{{ auth()->user()->isAdmin() ? '/admin/permohonan-surat' : '/layanan#riwayat-pengajuan' }}"
         class="btn btn-outline-light fw-semibold btn-sm px-3 py-2">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </div>

  <!-- Lembar Surat Resmi A4 -->
  @php
    $kodeKey     = $template['kode_key'] ?? \App\Models\SuratTemplate::detectKodeKey($permohonan->jenis_surat);
    $extra       = is_array($permohonan->data_tambahan) ? $permohonan->data_tambahan : [];
    $userPemohon = $permohonan->user;

    $desaText    = trim((string) $permohonan->desa);
    $desaLabel   = stripos($desaText, 'desa ') === 0 ? $desaText : ('Desa ' . ($desaText ?: 'Kertamukti'));
    $alamatKp    = 'Kp. ' . $permohonan->kepunduhan . ' RT. ' . $permohonan->rt . ' RW. ' . $permohonan->rw . ' ' . $desaLabel;
    $alamatFull  = $alamatKp . ' Kecamatan Ciawi Kabupaten Tasikmalaya';

    $tempatLahir     = $extra['tempat_lahir'] ?? $userPemohon?->tempat_lahir ?? '';
    $tanggalLahirRaw = $extra['tanggal_lahir'] ?? $userPemohon?->tanggal_lahir ?? '';
    $ttlDisplay      = (trim($tempatLahir) !== '' || trim((string) $tanggalLahirRaw) !== '')
        ? trim(($tempatLahir ?: '-') . ', ' . \App\Models\SuratTemplate::formatTanggal($tanggalLahirRaw))
        : '-';
    $jenisKelamin     = $extra['jenis_kelamin'] ?? $userPemohon?->jenis_kelamin ?? '-';
    $agama            = $extra['agama'] ?? $userPemohon?->agama ?? '-';
    $statusPerkawinan = $extra['status_perkawinan'] ?? $userPemohon?->status_perkawinan ?? '-';
    $pekerjaan        = $extra['pekerjaan'] ?? $userPemohon?->pekerjaan ?? '-';

    // Judul resmi surat (untuk Kelahiran/Kematian otomatis menyesuaikan pilihan peristiwa warga)
    $judulCetak = strtoupper($template['judul_surat'] ?? $permohonan->jenis_surat);
    if ($kodeKey === 'kelahiran_kematian' && !empty($extra['jenis_peristiwa'])) {
        if (str_contains($judulCetak, 'KELAHIRAN') && str_contains($judulCetak, 'KEMATIAN')) {
            $judulCetak = $extra['jenis_peristiwa'] === 'Kematian'
                ? 'SURAT KETERANGAN KEMATIAN'
                : 'SURAT KETERANGAN KELAHIRAN';
        }
    }
  @endphp

  <div class="sheet-container">
    <div id="surat-a4-sheet" class="surat-a4">
      <!-- KOP SURAT -->
      <div class="kop-header">
        <img src="{{ $setting->resolvedLogoUrl() }}"
             alt="Logo Desa"
             class="kop-logo"
             crossorigin="anonymous">
        <div class="kop-text">
          <p class="kop-kab">{{ $setting->pemerintah_kabupaten }}</p>
          <p class="kop-kec">{{ $setting->kecamatan }}</p>
          <p class="kop-desa">{{ $setting->nama_desa }}</p>
          <p class="kop-alamat">{{ $setting->alamat_kop }}</p>
          @if (!empty($setting->kontak_kop))
            <p class="kop-alamat">{{ $setting->kontak_kop }}</p>
          @endif
        </div>
      </div>

      <!-- JUDUL JENIS SURAT & NOMOR SURAT -->
      <div class="surat-title-block">
        <h2>{{ $judulCetak }}</h2>
        <p>Nomor : {{ $permohonan->nomor_surat }}</p>
      </div>

      <!-- PARAGRAF PEMBUKA -->
      <p class="surat-paragraph">
        {{ $template['paragraf_pembuka'] ?? $setting->paragraf_pembuka }}
      </p>

      <!-- DATA IDENTITAS & DETAIL KHUSUS TIAP JENIS SURAT -->
      @if ($kodeKey === 'sku')
        {{-- Format Resmi cth SKU.doc Desa Kertamukti --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 235px;">Nama</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>Bentuk Perusahaan</td>
            <td>:</td>
            <td>{{ $extra['bentuk_perusahaan'] ?? '-' }}</td>
          </tr>
          <tr>
            <td>Nomor Pokok Wajib Pajak (NPWP)</td>
            <td>:</td>
            <td>{{ $extra['npwp'] ?? '-' }}</td>
          </tr>
          <tr>
            <td>Alamat Tempat Tinggal</td>
            <td>:</td>
            <td>{{ $alamatKp }}</td>
          </tr>
          <tr>
            <td>Alamat Perusahaan</td>
            <td>:</td>
            <td>{{ $extra['alamat_perusahaan'] ?? $alamatKp }}</td>
          </tr>
          <tr>
            <td>Bidang Usaha</td>
            <td>:</td>
            <td>{{ $extra['bidang_usaha'] ?? '-' }}</td>
          </tr>
          <tr>
            <td>Jenis Dagang / Jasa Utama</td>
            <td>:</td>
            <td>{{ $extra['jenis_dagang_utama'] ?? '-' }}</td>
          </tr>
          <tr>
            <td>Keadaan Usahanya saat ini</td>
            <td>:</td>
            <td>{{ $extra['keadaan_usaha'] ?? '-' }}</td>
          </tr>
        </table>

      @elseif ($kodeKey === 'domisili')
        {{-- Format Resmi cth SURAT KETERANGAN DOMISILI.doc Desa Kertamukti --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 195px;">Nama</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Tempat, Tanggal lahir</td>
            <td>:</td>
            <td>{{ $ttlDisplay }}</td>
          </tr>
          <tr>
            <td>Jenis kelamin</td>
            <td>:</td>
            <td>{{ $jenisKelamin }}</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td>{{ $agama }}</td>
          </tr>
          <tr>
            <td>Status Perkawinan</td>
            <td>:</td>
            <td>{{ $statusPerkawinan }}</td>
          </tr>
          <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
        </table>

      @elseif ($kodeKey === 'sktm')
        {{-- Format SKTM Pendidikan & Kesehatan --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 225px;">Nama Lengkap</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $ttlDisplay }}</td>
          </tr>
          <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $jenisKelamin }}</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td>{{ $agama }}</td>
          </tr>
          <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
          @if (!empty($extra['peruntukan_sktm']))
            <tr>
              <td>Peruntukan SKTM</td>
              <td>:</td>
              <td>{{ $extra['peruntukan_sktm'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['nama_orang_tua']))
            <tr>
              <td>Nama Orang Tua / Kepala Keluarga</td>
              <td>:</td>
              <td>{{ $extra['nama_orang_tua'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['instansi_tujuan']))
            <tr>
              <td>Sekolah / Kampus / RS Tujuan</td>
              <td>:</td>
              <td>{{ $extra['instansi_tujuan'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['penghasilan_bulanan']))
            <tr>
              <td>Penghasilan Rata-rata / Bulan</td>
              <td>:</td>
              <td>{{ $extra['penghasilan_bulanan'] }}</td>
            </tr>
          @endif
        </table>

      @elseif ($kodeKey === 'kk_ktp')
        {{-- Format Pengantar KK & KTP-el --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 195px;">Nama Lengkap</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $ttlDisplay }}</td>
          </tr>
          <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $jenisKelamin }}</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td>{{ $agama }}</td>
          </tr>
          <tr>
            <td>Status Perkawinan</td>
            <td>:</td>
            <td>{{ $statusPerkawinan }}</td>
          </tr>
          <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
          @if (!empty($extra['jenis_pengurusan_kk']))
            <tr>
              <td>Jenis Pengurusan</td>
              <td>:</td>
              <td><strong>{{ $extra['jenis_pengurusan_kk'] }}</strong></td>
            </tr>
          @endif
          @if (!empty($extra['nomor_kk']))
            <tr>
              <td>Nomor Kartu Keluarga (KK)</td>
              <td>:</td>
              <td>{{ $extra['nomor_kk'] }}</td>
            </tr>
          @endif
        </table>

      @elseif ($kodeKey === 'nikah')
        {{-- Format Pengantar Nikah (Model N1 - N4) --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 205px;">Nama Lengkap</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $ttlDisplay }}</td>
          </tr>
          <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $jenisKelamin }}</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td>{{ $agama }}</td>
          </tr>
          <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
          @if (!empty($extra['status_sebelum_nikah']))
            <tr>
              <td>Status Sebelum Menikah</td>
              <td>:</td>
              <td>{{ $extra['status_sebelum_nikah'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['nama_ayah']))
            <tr>
              <td>Nama Ayah Kandung</td>
              <td>:</td>
              <td>{{ $extra['nama_ayah'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['nama_ibu']))
            <tr>
              <td>Nama Ibu Kandung</td>
              <td>:</td>
              <td>{{ $extra['nama_ibu'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['nama_calon_pasangan']))
            <tr>
              <td>Nama Calon Pasangan</td>
              <td>:</td>
              <td><strong>{{ $extra['nama_calon_pasangan'] }}</strong></td>
            </tr>
          @endif
          @if (!empty($extra['kua_tujuan']))
            <tr>
              <td>KUA Tujuan</td>
              <td>:</td>
              <td>{{ $extra['kua_tujuan'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['rencana_tgl_nikah']))
            <tr>
              <td>Rencana Tanggal Nikah</td>
              <td>:</td>
              <td>{{ \App\Models\SuratTemplate::formatTanggal($extra['rencana_tgl_nikah']) }}</td>
            </tr>
          @endif
        </table>

      @elseif ($kodeKey === 'kelahiran_kematian')
        {{-- Format Surat Keterangan Kelahiran / Kematian --}}
        <table class="biodata-table">
          @if (!empty($extra['jenis_peristiwa']))
            <tr>
              <td style="width: 215px;">Jenis Peristiwa</td>
              <td style="width: 14px;">:</td>
              <td><strong>{{ $extra['jenis_peristiwa'] }}</strong></td>
            </tr>
          @endif
          <tr>
            <td style="width: 215px;">{{ ($extra['jenis_peristiwa'] ?? '') === 'Kematian' ? 'Nama Almarhum / Almarhumah' : 'Nama Bayi / Subjek' }}</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $extra['nama_subjek'] ?? $permohonan->nama }}</strong></td>
          </tr>
          @if (!empty($extra['jk_subjek']))
            <tr>
              <td>Jenis Kelamin</td>
              <td>:</td>
              <td>{{ $extra['jk_subjek'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['tanggal_kejadian']))
            <tr>
              <td>Tanggal &amp; Jam Kejadian</td>
              <td>:</td>
              <td>
                {{ \App\Models\SuratTemplate::formatTanggal($extra['tanggal_kejadian']) }}
                @if (!empty($extra['jam_kejadian']))
                  Pukul {{ $extra['jam_kejadian'] }}
                @endif
              </td>
            </tr>
          @endif
          @if (!empty($extra['tempat_kejadian']))
            <tr>
              <td>Tempat Kejadian</td>
              <td>:</td>
              <td>{{ $extra['tempat_kejadian'] }}</td>
            </tr>
          @endif
          @if (!empty($extra['keterangan_peristiwa']))
            <tr>
              <td>{{ ($extra['jenis_peristiwa'] ?? '') === 'Kematian' ? 'Usia & Penyebab Meninggal' : 'Nama Orang Tua (Ayah & Ibu)' }}</td>
              <td>:</td>
              <td>{{ $extra['keterangan_peristiwa'] }}</td>
            </tr>
          @endif
          <tr>
            <td>Nama Pelapor</td>
            <td>:</td>
            <td>{{ $permohonan->nama }} (NIK: {{ $permohonan->nik }})</td>
          </tr>
          @if (!empty($extra['hubungan_pelapor']))
            <tr>
              <td>Hubungan Pelapor</td>
              <td>:</td>
              <td>{{ $extra['hubungan_pelapor'] }}</td>
            </tr>
          @endif
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
        </table>

      @elseif ($kodeKey === 'skck')
        {{-- Format Surat Pengantar SKCK --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 195px;">Nama Lengkap</td>
            <td style="width: 14px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $ttlDisplay }}</td>
          </tr>
          <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $jenisKelamin }}</td>
          </tr>
          <tr>
            <td>Agama</td>
            <td>:</td>
            <td>{{ $agama }}</td>
          </tr>
          <tr>
            <td>Status Perkawinan</td>
            <td>:</td>
            <td>{{ $statusPerkawinan }}</td>
          </tr>
          <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>{{ $pekerjaan }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
          @if (!empty($extra['kepolisian_tujuan']))
            <tr>
              <td>Kepolisian Tujuan</td>
              <td>:</td>
              <td><strong>{{ $extra['kepolisian_tujuan'] }}</strong></td>
            </tr>
          @endif
        </table>

      @else
        {{-- Fallback Surat Umum --}}
        <table class="biodata-table">
          <tr>
            <td style="width: 175px;">Nama Lengkap</td>
            <td style="width: 16px;">:</td>
            <td><strong>{{ $permohonan->nama }}</strong></td>
          </tr>
          <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $permohonan->nik }}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamatFull }}</td>
          </tr>
        </table>
      @endif

      <!-- PARAGRAF ISI KHUSUS SURAT -->
      <p class="surat-paragraph">
        {!! \App\Models\SuratTemplate::renderIsiHtml($template['paragraf_isi'] ?? '', $permohonan->keperluan) !!}
      </p>

      @if ($kodeKey === 'domisili')
        {{-- 3 Poin Pertimbangan Resmi cth SURAT KETERANGAN DOMISILI.doc --}}
        <p class="surat-paragraph mb-1">
          Keterangan ini kami berikan kepadanya berdasarkan sepengetahuan dan pertimbangan kami bahwa orang tersebut :
        </p>
        <ol class="domisili-points">
          <li>Penduduk Desa Kertamukti Kecamatan Ciawi Kab. Tasikmalaya</li>
          <li>Tinggal pada alamat tersebut di atas</li>
          <li>KTP-Elektronik : <strong>{{ $extra['status_ktp'] ?? '-' }}</strong></li>
          @if (!empty($extra['alamat_tujuan_pindah']))
            <li>Alamat Tujuan Pindah : <strong>{{ $extra['alamat_tujuan_pindah'] }}</strong></li>
          @endif
        </ol>
      @endif

      <!-- PARAGRAF PENUTUP -->
      <p class="surat-paragraph">
        {{ $template['paragraf_penutup'] ?? $setting->paragraf_penutup }}
      </p>

      <!-- BLOK TANDA TANGAN -->
      <div class="ttd-wrapper">
        <div class="ttd-box">
          <p class="mb-1">
            {{ $setting->tempat_surat }}, {{ ($permohonan->updated_at ?? now())->translatedFormat('d F Y') }}
          </p>
          <p class="mb-1">{{ $setting->jabatan_penandatangan }}</p>

          <div class="ttd-space">
            @if ($setting->ttd_stempel)
              <img src="{{ asset('storage/' . $setting->ttd_stempel) }}"
                   alt="Tanda Tangan"
                   class="ttd-img"
                   crossorigin="anonymous">
            @endif
          </div>

          <p class="ttd-name">{{ $setting->nama_penandatangan }}</p>
          @if (!empty($setting->nipd_penandatangan))
            <p class="ttd-nipd">NIPD : {{ $setting->nipd_penandatangan }}</p>
          @endif
        </div>
      </div>

      @if ($kodeKey === 'domisili')
        <p class="surat-footer-note">
          Surat Keterangan ini berlaku selama 1 (satu) bulan terhitung sejak keterangan ini diterbitkan
        </p>
      @endif
    </div>
  </div>

  <!-- html2pdf.js untuk Download PDF Langsung 1 Klik -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script>
    function generatePdfDownload() {
      const btn = document.getElementById('btnDownloadPdf');
      const element = document.getElementById('surat-a4-sheet');
      const fileName = @json('Surat_' . \Illuminate\Support\Str::slug($permohonan->jenis_surat . '_' . $permohonan->nama, '_') . '.pdf');

      if (typeof html2pdf === 'undefined') {
        window.print();
        return;
      }

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyiapkan PDF...';
      }

      element.classList.add('pdf-export-mode');

      const opt = {
        margin: 0,
        filename: fileName,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, logging: false, windowWidth: 1024 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
      };

      html2pdf().set(opt).from(element).save().then(function () {
        element.classList.remove('pdf-export-mode');
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-download me-1"></i>Download File PDF';
        }
      }).catch(function () {
        element.classList.remove('pdf-export-mode');
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-download me-1"></i>Download File PDF';
        }
        window.print();
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      const btn = document.getElementById('btnDownloadPdf');
      if (btn) {
        btn.addEventListener('click', generatePdfDownload);
      }

      const params = new URLSearchParams(window.location.search);
      if (params.get('autodownload') === '1') {
        setTimeout(generatePdfDownload, 600);
      }
    });
  </script>
</body>
</html>
