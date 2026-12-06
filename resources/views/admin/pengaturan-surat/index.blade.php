@extends('admin.layouts.main')

@section('content')
<style>
  /* Horizontal Editor-Style Tabs (Light Modernize Theme) */
  .surat-tabs-bar {
    display: flex;
    align-items: flex-end;
    gap: 4px;
    overflow-x: auto;
    background: #ecf2ff;
    padding: 8px 10px 0;
    border: 1px solid #dbeafe;
    border-bottom: 1px solid #dbeafe;
    border-radius: 12px 12px 0 0;
    scrollbar-width: thin;
    scrollbar-color: #93c5fd #ecf2ff;
  }

  .surat-tabs-bar::-webkit-scrollbar {
    height: 5px;
  }

  .surat-tabs-bar::-webkit-scrollbar-thumb {
    background: #93c5fd;
    border-radius: 4px;
  }

  .surat-tab-btn {
    border: 1px solid transparent;
    border-bottom: none;
    background: transparent;
    color: #475569;
    padding: 9px 15px;
    font-size: 0.85rem;
    font-weight: 600;
    border-radius: 8px 8px 0 0;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-top: 3px solid transparent;
    margin-bottom: -1px;
  }

  .surat-tab-btn:hover {
    background: rgba(93, 135, 255, 0.12);
    color: #5d87ff;
  }

  .surat-tab-btn.active {
    background: #ffffff;
    color: #5d87ff;
    border-color: #dbeafe;
    border-top: 3px solid #5d87ff;
    box-shadow: 0 -2px 8px rgba(93, 135, 255, 0.08);
  }

  .surat-tab-btn .tab-kode {
    font-size: 0.72rem;
    padding: 1px 6px;
    border-radius: 4px;
    background: #ffffff;
    color: #64748b;
    border: 1px solid #e2e8f0;
  }

  .surat-tab-btn.active .tab-kode {
    background: #ecf2ff;
    color: #5d87ff;
    border-color: #bfdbfe;
  }

  .surat-workspace-card {
    border-radius: 0 0 12px 12px;
    border: 1px solid #e2e8f0;
    border-top: none;
    background: #ffffff;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
  }

  .surat-editor-col {
    border-right: 1px solid #e2e8f0;
  }

  @media (max-width: 991.98px) {
    .surat-editor-col {
      border-right: none;
      border-bottom: 1px solid #e2e8f0;
    }
  }

  /* Preview Kertas Surat A4 */
  .surat-preview-wrap {
    background: #f1f5f9;
    padding: 1.5rem;
    height: 100%;
    border-radius: 0 0 12px 0;
  }

  .surat-preview-sticky {
    position: sticky;
    top: 85px;
  }

  .surat-preview-paper {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.09);
    padding: 2rem 2.25rem;
    font-family: "Times New Roman", Times, serif;
    color: #000000;
    line-height: 1.55;
    border-radius: 6px;
  }

  .kop-header {
    display: flex;
    align-items: center;
    border-bottom: 3px double #000000;
    padding-bottom: 12px;
    margin-bottom: 16px;
    gap: 14px;
  }

  .kop-logo {
    width: 72px;
    height: 72px;
    object-fit: contain;
    flex-shrink: 0;
  }

  .kop-text {
    flex: 1;
    text-align: center;
  }

  .kop-text .kop-kab {
    font-size: 15px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
    letter-spacing: 0.4px;
  }

  .kop-text .kop-kec {
    font-size: 14px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
  }

  .kop-text .kop-desa {
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
    margin: 2px 0;
    letter-spacing: 1px;
  }

  .kop-text .kop-alamat {
    font-size: 11.5px;
    font-style: italic;
    margin: 0;
  }

  .surat-title-block {
    text-align: center;
    margin-bottom: 16px;
  }

  .surat-title-block h4 {
    font-family: "Times New Roman", Times, serif;
    font-size: 15px;
    font-weight: bold;
    text-decoration: underline;
    text-transform: uppercase;
    margin: 0 0 2px;
    color: #000;
  }

  .surat-title-block p {
    font-size: 13.5px;
    margin: 0;
  }

  .surat-body-text {
    font-size: 13.5px;
    text-align: justify;
    text-indent: 26px;
    margin-bottom: 11px;
  }

  .surat-biodata-table {
    width: 100%;
    font-size: 13.5px;
    margin: 8px 0 12px 18px;
  }

  .surat-biodata-table td {
    padding: 2.5px 6px;
    vertical-align: top;
  }

  .surat-ttd-block {
    margin-top: 22px;
    display: flex;
    justify-content: flex-end;
  }

  .surat-ttd-box {
    width: 230px;
    text-align: center;
    font-size: 13.5px;
  }

  .ttd-img-preview {
    max-height: 68px;
    object-fit: contain;
    margin: 6px auto;
    display: block;
  }

  .surat-extra-list {
    font-size: 13px;
    margin: 4px 0 12px 34px;
    padding-left: 16px;
  }

  .surat-extra-list li {
    margin-bottom: 2px;
  }

  .surat-footer-note {
    font-size: 11.5px;
    font-style: italic;
    margin-top: 18px;
    margin-bottom: 0;
    border-top: 1px dashed #cbd5e1;
    padding-top: 6px;
  }
</style>

@php
  $activeTab = session('active_tab', 'kop');
  $shortLabels = [
    'kk_ktp'             => 'KK / KTP-el',
    'sktm'               => 'SKTM',
    'sku'                => 'SKU / UMKM',
    'nikah'              => 'Pengantar Nikah',
    'domisili'           => 'Domisili & Pindah',
    'kelahiran_kematian' => 'Kelahiran & Kematian',
    'skck'               => 'Pengantar SKCK',
  ];
  $initialTpl = $templates->firstWhere('kode_key', $activeTab) ?? $templates->first();
@endphp

<div class="row">
  <!-- Header Info Singkat -->
  <div class="col-lg-12 mb-3">
    <div class="card shadow-sm border-0 bg-primary text-white mb-0">
      <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <h5 class="fw-semibold text-white mb-1">Format, Kop &amp; Redaksi Surat Desa</h5>
          <small class="text-white-50">
            Pilih tab di bawah untuk mengatur <strong>Kop Surat</strong> atau mengedit <strong>isi masing-masing surat</strong> sambil langsung melihat <em>Live Preview</em> di sebelah kanan.
          </small>
        </div>
        <a href="/admin/permohonan-surat" class="btn btn-warning btn-sm fw-semibold">
          <i class="ti ti-inbox me-1"></i>Permohonan Masuk
        </a>
      </div>
    </div>
  </div>

  @if (session()->has('success'))
    <div class="col-lg-12">
      <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  @endif

  @if ($errors->any())
    <div class="col-lg-12">
      <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <ul class="mb-0 ps-3">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  @endif

  <!-- Workspace: Horizontal Tabs + Side-by-Side Editor & Live Preview -->
  <div class="col-lg-12">
    <!-- Tab Bar Horizontal (Gaya Editor) -->
    <div class="surat-tabs-bar" id="suratTabBar" role="tablist">
      <button type="button"
              class="surat-tab-btn {{ $activeTab === 'kop' ? 'active' : '' }}"
              data-tab-target="kop">
        <i class="ti ti-building-bank text-primary"></i>
        <span>Kop &amp; TTD</span>
      </button>

      @foreach($templates as $tpl)
        <button type="button"
                class="surat-tab-btn {{ $activeTab === $tpl->kode_key ? 'active' : '' }}"
                data-tab-target="{{ $tpl->kode_key }}">
          <i class="ti ti-file-text text-primary"></i>
          <span>{{ $shortLabels[$tpl->kode_key] ?? $tpl->nama_layanan }}</span>
          <span class="tab-kode">{{ $tpl->kode_nomor }}</span>
        </button>
      @endforeach
    </div>

    <!-- Split View: Kiri = Form Editor, Kanan = Live Preview Surat -->
    <div class="surat-workspace-card">
      <div class="row g-0">
        <!-- KOLOM KIRI: FORM EDITOR -->
        <div class="col-lg-5 surat-editor-col p-4">

          <!-- Panel 0: Kop & Penandatangan -->
          <div class="surat-tab-pane {{ $activeTab === 'kop' ? '' : 'd-none' }}" data-pane="kop">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
              <h6 class="fw-bold mb-0 text-dark"><i class="ti ti-settings me-1 text-primary"></i>Pengaturan Kop &amp; Penandatangan</h6>
              <span class="badge bg-light text-dark border">Berlaku Semua Surat</span>
            </div>

            <form action="{{ route('admin.pengaturan-surat.update') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label for="logo_kop" class="form-label fw-semibold small">Foto Logo Kop Surat (Opsional)</label>
                <input type="file" class="form-control form-control-sm" id="logo_kop" name="logo_kop" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted d-block mt-1">Kosongkan untuk otomatis mengikuti <strong>Logo Identitas Situs</strong>.</small>
                @if($setting->logo_kop && str_starts_with($setting->logo_kop, 'img-kop-surat/'))
                  <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" value="1" id="reset_logo_kop" name="reset_logo_kop">
                    <label class="form-check-label text-primary small" for="reset_logo_kop">
                      Reset ke Logo Identitas Situs otomatis
                    </label>
                  </div>
                @endif
              </div>

              <div class="mb-2">
                <label for="pemerintah_kabupaten" class="form-label fw-semibold small">Baris 1 Kop (Pemerintah Kabupaten) <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" id="pemerintah_kabupaten" name="pemerintah_kabupaten" value="{{ old('pemerintah_kabupaten', $setting->pemerintah_kabupaten) }}" required>
              </div>

              <div class="mb-2">
                <label for="kecamatan" class="form-label fw-semibold small">Baris 2 Kop (Kecamatan) <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $setting->kecamatan) }}" required>
              </div>

              <div class="mb-2">
                <label for="nama_desa" class="form-label fw-semibold small">Baris 3 Kop (Nama Desa) <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" id="nama_desa" name="nama_desa" value="{{ old('nama_desa', $setting->nama_desa) }}" required>
              </div>

              <div class="mb-2">
                <label for="alamat_kop" class="form-label fw-semibold small">Alamat Lengkap pada Kop Surat <span class="text-danger">*</span></label>
                <textarea class="form-control form-control-sm" id="alamat_kop" name="alamat_kop" rows="2" required>{{ old('alamat_kop', $setting->alamat_kop) }}</textarea>
              </div>

              <div class="mb-3">
                <label for="kontak_kop" class="form-label fw-semibold small">Kontak / E-Mail &amp; Website pada Kop (Opsional)</label>
                <input type="text"
                       class="form-control form-control-sm"
                       id="kontak_kop"
                       name="kontak_kop"
                       value="{{ old('kontak_kop', $setting->kontak_kop) }}"
                       placeholder="E-Mail : ds_kertamukti@yahoo.co.id   Website : kertamuktidesa.id">
              </div>

              <input type="hidden" name="paragraf_pembuka" value="{{ $setting->paragraf_pembuka }}">
              <input type="hidden" name="paragraf_penutup" value="{{ $setting->paragraf_penutup }}">

              <hr class="my-3">

              <div class="row g-2 mb-2">
                <div class="col-5">
                  <label for="tempat_surat" class="form-label fw-semibold small">Tempat Surat <span class="text-danger">*</span></label>
                  <input type="text" class="form-control form-control-sm" id="tempat_surat" name="tempat_surat" value="{{ old('tempat_surat', $setting->tempat_surat) }}" required>
                </div>
                <div class="col-7">
                  <label for="jabatan_penandatangan" class="form-label fw-semibold small">Jabatan Penandatangan <span class="text-danger">*</span></label>
                  <input type="text" class="form-control form-control-sm" id="jabatan_penandatangan" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $setting->jabatan_penandatangan) }}" required>
                </div>
              </div>

              <div class="row g-2 mb-2">
                <div class="col-6">
                  <label for="nama_penandatangan" class="form-label fw-semibold small">Nama Pejabat <span class="text-danger">*</span></label>
                  <input type="text" class="form-control form-control-sm" id="nama_penandatangan" name="nama_penandatangan" value="{{ old('nama_penandatangan', $setting->nama_penandatangan) }}" required>
                </div>
                <div class="col-6">
                  <label for="nipd_penandatangan" class="form-label fw-semibold small">NIPD (Opsional)</label>
                  <input type="text"
                         class="form-control form-control-sm"
                         id="nipd_penandatangan"
                         name="nipd_penandatangan"
                         value="{{ old('nipd_penandatangan', $setting->nipd_penandatangan) }}"
                         placeholder="19810813 32062009 0003">
                </div>
              </div>

              <div class="mb-3">
                <label for="ttd_stempel" class="form-label fw-semibold small">Gambar Tanda Tangan / Stempel (Opsional)</label>
                <input type="file" class="form-control form-control-sm" id="ttd_stempel" name="ttd_stempel" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted d-block mt-1">Kosongkan bila tanda tangan/stempel dilakukan basah di kantor desa.</small>
                @if($setting->ttd_stempel)
                  <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" value="1" id="hapus_ttd" name="hapus_ttd">
                    <label class="form-check-label text-danger small" for="hapus_ttd">
                      Hapus gambar TTD/stempel saat ini
                    </label>
                  </div>
                @endif
              </div>

              <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="ti ti-device-floppy me-1"></i>Simpan Kop &amp; Penandatangan
              </button>
            </form>
          </div>

          <!-- Panel 1..7: Editor Masing-Masing Jenis Surat -->
          @foreach($templates as $tpl)
            <div class="surat-tab-pane {{ $activeTab === $tpl->kode_key ? '' : 'd-none' }}" data-pane="{{ $tpl->kode_key }}">
              <div class="mb-3 pb-2 border-bottom">
                <h6 class="fw-bold mb-1 text-dark">
                  <i class="ti ti-file-description me-1 text-primary"></i>{{ $tpl->nama_layanan }}
                </h6>
                <small class="text-muted">Ketik perubahan di bawah — tampilan surat di sebelah kanan langsung berubah otomatis.</small>
              </div>

              <form action="{{ route('admin.pengaturan-surat.template.update', $tpl->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Judul Resmi Tercetak di Surat <span class="text-danger">*</span></label>
                  <input type="text"
                         name="judul_surat"
                         class="form-control form-control-sm tpl-live-input"
                         data-tpl-key="{{ $tpl->kode_key }}"
                         data-field="judul"
                         value="{{ $tpl->judul_surat }}"
                         required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Kode Klasifikasi Nomor Surat <span class="text-danger">*</span></label>
                  <input type="text"
                         name="kode_nomor"
                         class="form-control form-control-sm tpl-live-input"
                         data-tpl-key="{{ $tpl->kode_key }}"
                         data-field="kode"
                         value="{{ $tpl->kode_nomor }}"
                         required>
                  <small class="text-muted">Format otomatis saat ACC: <code>{{ $tpl->kode_nomor }} / 001 / {{ $tpl->kode_key === 'sku' ? 'Des' : 'Ds' }} / {{ date('Y') }}</code></small>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Paragraf Pembuka <span class="text-danger">*</span></label>
                  <textarea name="paragraf_pembuka"
                            class="form-control form-control-sm tpl-live-input"
                            data-tpl-key="{{ $tpl->kode_key }}"
                            data-field="pembuka"
                            rows="3"
                            required>{{ $tpl->paragraf_pembuka }}</textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Paragraf Isi Khusus Surat <span class="text-danger">*</span></label>
                  <textarea name="paragraf_isi"
                            class="form-control form-control-sm tpl-live-input"
                            data-tpl-key="{{ $tpl->kode_key }}"
                            data-field="isi"
                            rows="5"
                            required>{{ $tpl->paragraf_isi }}</textarea>
                  <small class="text-muted">Gunakan <code>{keperluan}</code> agar keperluan yang diketik warga otomatis muncul di sini.</small>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Paragraf Penutup <span class="text-danger">*</span></label>
                  <textarea name="paragraf_penutup"
                            class="form-control form-control-sm tpl-live-input"
                            data-tpl-key="{{ $tpl->kode_key }}"
                            data-field="penutup"
                            rows="3"
                            required>{{ $tpl->paragraf_penutup }}</textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-semibold">
                  <i class="ti ti-device-floppy me-1"></i>Simpan Redaksi {{ $shortLabels[$tpl->kode_key] ?? 'Surat Ini' }}
                </button>
              </form>
            </div>
          @endforeach
        </div>

        <!-- KOLOM KANAN: LIVE PREVIEW SURAT RESMI A4 -->
        <div class="col-lg-7">
          <div class="surat-preview-wrap">
            <div class="surat-preview-sticky">
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                <span class="badge bg-primary px-3 py-2">
                  <i class="ti ti-eye me-1"></i>Live Preview: <span id="preview_active_label">{{ $shortLabels[$initialTpl?->kode_key ?? ''] ?? ($initialTpl?->nama_layanan ?? 'Surat') }}</span>
                </span>
                <small class="text-muted">Tampilan asli saat di-download PDF oleh warga</small>
              </div>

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
                    <p class="kop-alamat {{ $setting->kontak_kop ? '' : 'd-none' }}" id="preview_kontak_kop">{{ $setting->kontak_kop }}</p>
                  </div>
                </div>

                <!-- JUDUL JENIS SURAT & NOMOR SURAT -->
                <div class="surat-title-block">
                  <h4 id="preview_judul_surat">{{ $initialTpl?->judul_surat ?? 'SURAT KETERANGAN DESA' }}</h4>
                  <p>Nomor: <span class="text-primary fw-bold" id="preview_nomor_surat">{{ ($initialTpl?->kode_nomor ?? '474') . ' / 001 / ' . (($initialTpl?->kode_key ?? '') === 'sku' ? 'Des' : 'Ds') . ' / ' . date('Y') }}</span></p>
                </div>

                <!-- PARAGRAF PEMBUKA -->
                <p class="surat-body-text" id="preview_pembuka">
                  {{ $initialTpl?->paragraf_pembuka ?? $setting->paragraf_pembuka }}
                </p>

                <!-- TABEL DATA DINAMIS SESUAI JENIS SURAT -->
                <table class="surat-biodata-table" id="preview_detail_table">
                  <tr>
                    <td style="width: 175px;">Nama Lengkap</td>
                    <td style="width: 14px;">:</td>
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
                    <td>Kp. [Kepunduhan] RT. 001 RW. 001 Desa Kertamukti</td>
                  </tr>
                </table>

                <!-- PARAGRAF ISI KHUSUS TIAP SURAT -->
                <p class="surat-body-text" id="preview_isi_surat">
                  {!! \App\Models\SuratTemplate::renderIsiHtml($initialTpl?->paragraf_isi ?? '', 'Contoh Keperluan Warga') !!}
                </p>

                <!-- BLOK POIN KHUSUS (MIS. 3 POIN PERTIMBANGAN DOMISILI) -->
                <div id="preview_extra_block" class="d-none"></div>

                <!-- PARAGRAF PENUTUP -->
                <p class="surat-body-text" id="preview_penutup">
                  {{ $initialTpl?->paragraf_penutup ?? $setting->paragraf_penutup }}
                </p>

                <!-- TANDA TANGAN -->
                <div class="surat-ttd-block">
                  <div class="surat-ttd-box">
                    <p class="mb-1"><span id="preview_tempat">{{ $setting->tempat_surat }}</span>, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="mb-2" id="preview_jabatan">{{ $setting->jabatan_penandatangan }}</p>

                    <div id="preview_ttd_wrapper" style="min-height: 68px; display: flex; align-items: center; justify-content: center;">
                      @if($setting->ttd_stempel)
                        <img id="preview_ttd_img" src="{{ asset('storage/' . $setting->ttd_stempel) }}" alt="TTD" class="ttd-img-preview">
                      @else
                        <img id="preview_ttd_img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="TTD" class="ttd-img-preview d-none">
                      @endif
                    </div>

                    <p class="fw-bold text-decoration-underline mb-0" id="preview_nama_pejabat">{{ $setting->nama_penandatangan }}</p>
                    <p class="mb-0 {{ $setting->nipd_penandatangan ? '' : 'd-none' }}" id="preview_nipd" style="font-size: 12px;">NIPD : {{ $setting->nipd_penandatangan }}</p>
                  </div>
                </div>

                <!-- CATATAN MASA BERLAKU (KHUSUS DOMISILI) -->
                <p class="surat-footer-note d-none" id="preview_footer_note"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tahunIni = new Date().getFullYear();

    // 1. Live update untuk Kop & Penandatangan
    const mapKopText = [
      ['pemerintah_kabupaten', 'preview_kab'],
      ['kecamatan', 'preview_kec'],
      ['nama_desa', 'preview_desa'],
      ['alamat_kop', 'preview_alamat'],
      ['tempat_surat', 'preview_tempat'],
      ['jabatan_penandatangan', 'preview_jabatan'],
      ['nama_penandatangan', 'preview_nama_pejabat'],
    ];

    mapKopText.forEach(([inputId, previewId]) => {
      const inputEl = document.getElementById(inputId);
      const previewEl = document.getElementById(previewId);
      if (inputEl && previewEl) {
        inputEl.addEventListener('input', function () {
          previewEl.textContent = this.value;
        });
      }
    });

    const kontakKopInput = document.getElementById('kontak_kop');
    const kontakKopPrev  = document.getElementById('preview_kontak_kop');
    if (kontakKopInput && kontakKopPrev) {
      kontakKopInput.addEventListener('input', function () {
        const val = this.value.trim();
        kontakKopPrev.textContent = val;
        kontakKopPrev.classList.toggle('d-none', val === '');
      });
    }

    const nipdInput = document.getElementById('nipd_penandatangan');
    const nipdPrev  = document.getElementById('preview_nipd');
    if (nipdInput && nipdPrev) {
      nipdInput.addEventListener('input', function () {
        const val = this.value.trim();
        nipdPrev.textContent = val ? ('NIPD : ' + val) : '';
        nipdPrev.classList.toggle('d-none', val === '');
      });
    }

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

    // 2. Helper render live preview untuk tiap jenis surat (menyesuaikan contoh resmi Desa Kertamukti)
    const prevLabel      = document.getElementById('preview_active_label');
    const prevJudul      = document.getElementById('preview_judul_surat');
    const prevNomor      = document.getElementById('preview_nomor_surat');
    const prevPembuka    = document.getElementById('preview_pembuka');
    const prevTable      = document.getElementById('preview_detail_table');
    const prevIsi        = document.getElementById('preview_isi_surat');
    const prevExtraBlock = document.getElementById('preview_extra_block');
    const prevPenutup    = document.getElementById('preview_penutup');
    const prevFooterNote = document.getElementById('preview_footer_note');

    const previewSchemas = {
      sku: {
        suffix: 'Des',
        keperluanContoh: 'Persyaratan pengajuan KUR Bank / Pendaftaran NIB UMKM',
        rows: [
          ['Nama', '[Nama Warga Pemohon]', true],
          ['Bentuk Perusahaan', 'Perorangan'],
          ['Nomor Pokok Wajib Pajak (NPWP)', '-'],
          ['Alamat Tempat Tinggal', 'Kp. Kertamukti RT. 001 RW. 001 Desa Kertamukti'],
          ['Alamat Perusahaan', 'Kp. Kertamukti RT. 001 RW. 001 Desa Kertamukti'],
          ['Bidang Usaha', 'Perdagangan / Kuliner'],
          ['Jenis Dagang / Jasa Utama', 'Warung Sembako & Kuliner'],
          ['Keadaan Usahanya saat ini', 'Aktif / Lancar'],
        ],
        extraHtml: '',
        footerNote: '',
      },
      domisili: {
        suffix: 'Ds',
        keperluanContoh: 'Melengkapi persyaratan administrasi / melamar kerja',
        rows: [
          ['Nama', '[Nama Warga Pemohon]', true],
          ['NIK', '3206200101950001'],
          ['Tempat, Tanggal lahir', 'Tasikmalaya, 12-08-1995'],
          ['Jenis kelamin', 'Laki-laki'],
          ['Agama', 'Islam'],
          ['Status Perkawinan', 'Kawin'],
          ['Pekerjaan', 'Wiraswasta'],
          ['Alamat', 'Kp. Kertamukti RT. 001 RW. 001 Desa Kertamukti Kecamatan Ciawi Kabupaten Tasikmalaya'],
        ],
        extraHtml:
          '<p class="surat-body-text mb-1">Keterangan ini kami berikan kepadanya berdasarkan sepengetahuan dan pertimbangan kami bahwa orang tersebut :</p>' +
          '<ol class="surat-extra-list">' +
            '<li>Penduduk Desa Kertamukti Kecamatan Ciawi Kab. Tasikmalaya</li>' +
            '<li>Tinggal pada alamat tersebut di atas</li>' +
            '<li>KTP-Elektronik : <strong>Sudah Memiliki e-KTP</strong></li>' +
          '</ol>',
        footerNote: 'Surat Keterangan ini berlaku selama 1 (satu) bulan terhitung sejak keterangan ini diterbitkan',
      },
      sktm: {
        suffix: 'Ds',
        keperluanContoh: 'Pengajuan KIP Kuliah / Keringanan Biaya Sekolah',
        rows: [
          ['Nama Lengkap', '[Nama Warga Pemohon]', true],
          ['NIK', '3206200101040002'],
          ['Tempat, Tanggal Lahir', 'Tasikmalaya, 15-05-2004'],
          ['Jenis Kelamin', 'Perempuan'],
          ['Agama', 'Islam'],
          ['Pekerjaan', 'Pelajar / Mahasiswa'],
          ['Alamat', 'Kp. Cibuyut RT. 002 RW. 001 Desa Kertamukti'],
          ['Peruntukan SKTM', 'Pendidikan / Beasiswa'],
          ['Nama Orang Tua / KK', '[Nama Kepala Keluarga]'],
          ['Sekolah / Kampus / RS Tujuan', 'SMAN 1 Ciawi / Universitas Siliwangi'],
          ['Penghasilan Rata-rata / Bulan', '< Rp 1.000.000'],
        ],
        extraHtml: '',
        footerNote: '',
      },
      kk_ktp: {
        suffix: 'Ds',
        keperluanContoh: 'Pembuatan KTP-el baru / Pembaruan Kartu Keluarga',
        rows: [
          ['Nama Lengkap', '[Nama Warga Pemohon]', true],
          ['NIK', '3206200101900003'],
          ['Tempat, Tanggal Lahir', 'Tasikmalaya, 20-03-1990'],
          ['Jenis Kelamin', 'Laki-laki'],
          ['Agama', 'Islam'],
          ['Status Perkawinan', 'Kawin'],
          ['Pekerjaan', 'Wiraswasta'],
          ['Alamat', 'Kp. Sukamaju RT. 001 RW. 002 Desa Kertamukti'],
          ['Jenis Pengurusan', 'Pembaruan KK (Tambah/Ubah Data)'],
          ['Nomor KK', '3206201234560001'],
        ],
        extraHtml: '',
        footerNote: '',
      },
      nikah: {
        suffix: 'Ds',
        keperluanContoh: 'Pengurusan administrasi pernikahan (N1 - N4) ke KUA Ciawi',
        rows: [
          ['Nama Lengkap', '[Nama Warga Pemohon]', true],
          ['NIK', '3206200101980004'],
          ['Tempat, Tanggal Lahir', 'Tasikmalaya, 10-11-1998'],
          ['Jenis Kelamin', 'Laki-laki'],
          ['Agama', 'Islam'],
          ['Pekerjaan', 'Karyawan Swasta'],
          ['Alamat', 'Kp. Karangmukti RT. 003 RW. 001 Desa Kertamukti'],
          ['Status Sebelum Menikah', 'Jejaka'],
          ['Nama Ayah Kandung', '[Nama Ayah Kandung]'],
          ['Nama Ibu Kandung', '[Nama Ibu Kandung]'],
          ['Nama Calon Pasangan', '[Nama Calon Pasangan]'],
          ['KUA Tujuan', 'KUA Kecamatan Ciawi'],
        ],
        extraHtml: '',
        footerNote: '',
      },
      kelahiran_kematian: {
        suffix: 'Ds',
        keperluanContoh: 'Pengurusan Akta Kelahiran / Kematian di Disdukcapil',
        rows: [
          ['Jenis Peristiwa', 'Kelahiran'],
          ['Nama Bayi / Almarhum(ah)', '[Nama Bayi / Almarhum(ah)]', true],
          ['Jenis Kelamin', 'Laki-laki'],
          ['Tanggal & Jam Kejadian', '01-12-2026 Pukul 08:30 WIB'],
          ['Tempat Kejadian', 'Puskesmas Ciawi, Tasikmalaya'],
          ['Nama Orang Tua / Keterangan', 'Anak dari Tn. [Ayah] & Ny. [Ibu]'],
          ['Pelapor (Hubungan)', '[Nama Pelapor] (Ayah Kandung)'],
          ['Alamat Pelapor', 'Kp. Jamilega RT. 001 RW. 001 Desa Kertamukti'],
        ],
        extraHtml: '',
        footerNote: '',
      },
      skck: {
        suffix: 'Ds',
        keperluanContoh: 'Melamar pekerjaan / Persyaratan CPNS',
        rows: [
          ['Nama Lengkap', '[Nama Warga Pemohon]', true],
          ['NIK', '3206200101990005'],
          ['Tempat, Tanggal Lahir', 'Tasikmalaya, 04-07-1999'],
          ['Jenis Kelamin', 'Laki-laki'],
          ['Agama', 'Islam'],
          ['Status Perkawinan', 'Belum Kawin'],
          ['Pekerjaan', 'Pelajar / Mahasiswa'],
          ['Alamat', 'Kp. Mulyarasa RT. 002 RW. 002 Desa Kertamukti'],
          ['Kepolisian Tujuan', 'Polsek Ciawi / Polres Tasikmalaya'],
        ],
        extraHtml: '',
        footerNote: '',
      },
    };

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    function renderDetailRows(rows) {
      if (!prevTable) return;
      prevTable.innerHTML = rows.map(([label, val, isBold], idx) => {
        const wAttr = idx === 0 ? ' style="width: 195px;"' : '';
        const cAttr = idx === 0 ? ' style="width: 14px;"' : '';
        const valHtml = isBold ? ('<strong>' + escapeHtml(val) + '</strong>') : escapeHtml(val);
        return '<tr><td' + wAttr + '>' + escapeHtml(label) + '</td><td' + cAttr + '>:</td><td>' + valHtml + '</td></tr>';
      }).join('');
    }

    function syncPreviewFromPane(paneKey, labelText) {
      const pane = document.querySelector('.surat-tab-pane[data-pane="' + paneKey + '"]');
      if (!pane) return;

      const schema    = previewSchemas[paneKey] || previewSchemas.kk_ktp;
      const judulEl   = pane.querySelector('[data-field="judul"]');
      const kodeEl    = pane.querySelector('[data-field="kode"]');
      const pembukaEl = pane.querySelector('[data-field="pembuka"]');
      const isiEl     = pane.querySelector('[data-field="isi"]');
      const penutupEl = pane.querySelector('[data-field="penutup"]');

      if (prevLabel && labelText) prevLabel.textContent = labelText;
      if (prevJudul && judulEl) prevJudul.textContent = judulEl.value;
      if (prevNomor && kodeEl) prevNomor.textContent = (kodeEl.value || '474') + ' / 001 / ' + schema.suffix + ' / ' + tahunIni;
      if (prevPembuka && pembukaEl) prevPembuka.textContent = pembukaEl.value;
      renderDetailRows(schema.rows);
      if (prevIsi && isiEl) {
        prevIsi.innerHTML = escapeHtml(isiEl.value).replace('{keperluan}', '<strong>' + escapeHtml(schema.keperluanContoh) + '</strong>');
      }
      if (prevExtraBlock) {
        if (schema.extraHtml) {
          prevExtraBlock.innerHTML = schema.extraHtml;
          prevExtraBlock.classList.remove('d-none');
        } else {
          prevExtraBlock.innerHTML = '';
          prevExtraBlock.classList.add('d-none');
        }
      }
      if (prevPenutup && penutupEl) prevPenutup.textContent = penutupEl.value;
      if (prevFooterNote) {
        if (schema.footerNote) {
          prevFooterNote.textContent = schema.footerNote;
          prevFooterNote.classList.remove('d-none');
        } else {
          prevFooterNote.textContent = '';
          prevFooterNote.classList.add('d-none');
        }
      }
    }

    // 3. Klik Tab Horizontal -> pindah editor kiri + update live preview kanan secara instan
    const tabBtns = document.querySelectorAll('.surat-tab-btn');
    const tabPanes = document.querySelectorAll('.surat-tab-pane');

    tabBtns.forEach(btn => {
      btn.addEventListener('click', function () {
        const target = this.getAttribute('data-tab-target');

        tabBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        tabPanes.forEach(p => {
          if (p.getAttribute('data-pane') === target) {
            p.classList.remove('d-none');
          } else {
            p.classList.add('d-none');
          }
        });

        if (target !== 'kop') {
          const labelSpan = this.querySelector('span');
          syncPreviewFromPane(target, labelSpan ? labelSpan.textContent : '');
        }
      });
    });

    // 4. Real-time keystroke preview saat admin mengetik redaksi surat apa pun
    document.querySelectorAll('.tpl-live-input').forEach(input => {
      input.addEventListener('input', function () {
        const key = this.getAttribute('data-tpl-key');
        const activeBtn = document.querySelector('.surat-tab-btn[data-tab-target="' + key + '"] span');
        syncPreviewFromPane(key, activeBtn ? activeBtn.textContent : '');
      });
    });

    // 5. Sinkronkan tampilan awal preview saat halaman dimuat
    const initialKey = @json($initialTpl?->kode_key ?? 'kk_ktp');
    const initialBtn = document.querySelector('.surat-tab-btn[data-tab-target="' + initialKey + '"] span');
    syncPreviewFromPane(initialKey, initialBtn ? initialBtn.textContent : '');
  });
</script>
@endsection
