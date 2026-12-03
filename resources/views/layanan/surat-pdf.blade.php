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
      padding: 18mm 20mm;
      box-shadow: 0 12px 35px rgba(15, 23, 42, 0.18);
      box-sizing: border-box;
      color: #000000;
      line-height: 1.6;
    }

    .surat-a4.pdf-export-mode {
      width: 210mm !important;
      min-height: auto !important;
      padding: 18mm 20mm !important;
      box-shadow: none !important;
    }

    .kop-header {
      display: flex;
      align-items: center;
      border-bottom: 3px double #000000;
      padding-bottom: 12px;
      margin-bottom: 22px;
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
      margin: 20px 0 24px;
    }

    .surat-title-block h2 {
      font-family: "Times New Roman", Times, serif;
      font-size: 14pt;
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      margin: 0 0 4px;
      color: #000000;
    }

    .surat-title-block p {
      font-size: 12pt;
      margin: 0;
    }

    .surat-paragraph {
      font-size: 12pt;
      text-align: justify;
      text-indent: 36px;
      margin-bottom: 16px;
    }

    .biodata-table {
      width: 100%;
      font-size: 12pt;
      margin: 12px 0 20px 28px;
      border-collapse: collapse;
    }

    .biodata-table td {
      padding: 4px 6px;
      vertical-align: top;
    }

    .ttd-wrapper {
      margin-top: 38px;
      display: flex;
      justify-content: flex-end;
    }

    .ttd-box {
      width: 260px;
      text-align: center;
      font-size: 12pt;
    }

    .ttd-space {
      min-height: 80px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 6px 0;
    }

    .ttd-img {
      max-height: 80px;
      max-width: 180px;
      object-fit: contain;
    }

    .ttd-name {
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      margin: 0;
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
        </div>
      </div>

      <!-- JUDUL JENIS SURAT & NOMOR SURAT -->
      <div class="surat-title-block">
        <h2>{{ strtoupper($permohonan->jenis_surat) }}</h2>
        <p>Nomor: {{ $permohonan->nomor_surat }}</p>
      </div>

      <!-- PARAGRAF PEMBUKA -->
      <p class="surat-paragraph">
        {{ $setting->paragraf_pembuka }}
      </p>

      <!-- DATA IDENTITAS WARGA -->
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
          <td>RT {{ $permohonan->rt }} / RW {{ $permohonan->rw }}, Kepunduhan {{ $permohonan->kepunduhan }}, {{ $permohonan->desa }}</td>
        </tr>
        <tr>
          <td>Jenis Layanan / Surat</td>
          <td>:</td>
          <td>{{ $permohonan->jenis_surat }}</td>
        </tr>
        <tr>
          <td>Keperluan</td>
          <td>:</td>
          <td>{{ $permohonan->keperluan }}</td>
        </tr>
      </table>

      <!-- PARAGRAF PENUTUP -->
      <p class="surat-paragraph">
        {{ $setting->paragraf_penutup }}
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
        </div>
      </div>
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
