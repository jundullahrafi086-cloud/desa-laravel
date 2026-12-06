@extends('admin.layouts.main')

@push('styles')
<style>
    .modal-lampiran-preview {
        overflow: hidden !important;
    }
    .modal-lampiran-dialog {
        max-width: min(980px, 94vw);
        width: 94vw;
        height: 88vh;
        margin: 6vh auto;
        transition: all 0.2s ease;
    }
    .modal-lampiran-dialog.is-expanded {
        max-width: 98vw;
        width: 98vw;
        height: 96vh;
        margin: 2vh auto;
    }
    .modal-lampiran-dialog .modal-content {
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.28);
    }
    .modal-lampiran-dialog .modal-header {
        flex-shrink: 0;
        padding: 0.65rem 1.15rem;
    }
    .modal-lampiran-dialog .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        padding: 0.65rem;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #f1f5f9;
    }
    .modal-lampiran-dialog .lampiran-pdf-frame {
        flex: 1 1 auto;
        width: 100%;
        height: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
    }
    .modal-lampiran-dialog .lampiran-img-stage {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0.75rem;
    }
    .modal-lampiran-dialog .lampiran-img-stage img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 6px;
    }
    .modal-lampiran-dialog .modal-footer {
        flex-shrink: 0;
        padding: 0.55rem 1.15rem;
        background: #ffffff;
    }
    @media (max-width: 767.98px) {
        .modal-lampiran-dialog {
            max-width: 96vw;
            width: 96vw;
            height: 92vh;
            margin: 4vh auto;
        }
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-md-4">
        <div class="card bg-warning text-white shadow-sm mb-3">
            <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white fw-semibold mb-1">Menunggu Verifikasi</h6>
                    <h3 class="text-white fw-bold mb-0">{{ $totalMenunggu }}</h3>
                </div>
                <i class="ti ti-clock-hour-4" style="font-size: 2.2rem; opacity: 0.85;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm mb-3">
            <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white fw-semibold mb-1">Disetujui (ACC)</h6>
                    <h3 class="text-white fw-bold mb-0">{{ $totalDiterima }}</h3>
                </div>
                <i class="ti ti-circle-check" style="font-size: 2.2rem; opacity: 0.85;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white shadow-sm mb-3">
            <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white fw-semibold mb-1">Ditolak</h6>
                    <h3 class="text-white fw-bold mb-0">{{ $totalDitolak }}</h3>
                </div>
                <i class="ti ti-circle-x" style="font-size: 2.2rem; opacity: 0.85;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card shadow-lg w-100">
            <div class="card-header bg-primary">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title fw-semibold text-white mb-0">Daftar Permohonan Surat Warga</h5>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <a href="/admin/pengaturan-surat" class="btn btn-light btn-sm fw-semibold me-1">
                            <i class="ti ti-file-settings me-1"></i>Atur Kop &amp; Format Surat
                        </a>
                        <a href="/admin/layanan" class="btn btn-warning btn-sm fw-semibold">
                            <i class="ti ti-list me-1"></i>Jenis Layanan
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="table_permohonan" class="table display align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pemohon (Nama &amp; NIK)</th>
                                <th>Alamat Warga</th>
                                <th>Jenis Surat &amp; Keperluan</th>
                                <th>Lampiran</th>
                                <th>Status &amp; No. Surat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permohonans as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $item->nama }}</div>
                                        <small class="text-muted">NIK: {{ $item->nik }}</small>
                                    </td>
                                    <td>
                                        RT {{ $item->rt }} / RW {{ $item->rw }}<br>
                                        <small class="text-muted">Kepunduhan {{ $item->kepunduhan }}, {{ $item->desa }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary">{{ $item->jenis_surat }}</div>
                                        <small class="text-muted d-block">Keperluan: {{ $item->keperluan }}</small>
                                        @php
                                            $extraList = \App\Models\SuratTemplate::formatExtraSummary($item->data_tambahan);
                                        @endphp
                                        @if (!empty($extraList))
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                @foreach (array_slice($extraList, 0, 2, true) as $kLabel => $kVal)
                                                    <span class="badge bg-light text-dark border fw-normal" style="font-size: 0.72rem; white-space: normal; text-align: left;">
                                                        <strong>{{ $kLabel }}:</strong> {{ \Illuminate\Support\Str::limit($kVal, 38) }}
                                                    </span>
                                                @endforeach
                                                @if (count($extraList) > 2)
                                                    <button type="button"
                                                            class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold"
                                                            style="font-size: 0.72rem; cursor: pointer;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalApprove{{ $item->id }}">
                                                        +{{ count($extraList) - 2 }} rincian lainnya
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->lampiran)
                                            @php
                                                $lampExt  = strtolower(pathinfo($item->lampiran, PATHINFO_EXTENSION));
                                                $lampSlug = 'Lampiran_' . $item->id . '_' . \Illuminate\Support\Str::slug($item->nama ?: 'warga', '_') . ($lampExt ? '.' . $lampExt : '');
                                                $lampUrl  = route('layanan.permohonan.lampiran', ['id' => $item->id, 'filename' => $lampSlug], false);
                                            @endphp
                                            <div class="d-flex flex-wrap gap-1">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary btn-preview-lampiran"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalLampiran{{ $item->id }}"
                                                        title="Pratinjau Berkas Lampiran">
                                                    <i class="ti ti-eye me-1"></i>Lihat Berkas
                                                </button>
                                                <a href="{{ $lampUrl }}?download=1"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Download Berkas">
                                                    <i class="ti ti-download"></i>
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status === 'menunggu')
                                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                        @elseif ($item->status === 'diterima')
                                            <span class="badge bg-success mb-1">Disetujui (ACC)</span>
                                            <div class="small fw-semibold text-dark">No: {{ $item->nomor_surat }}</div>
                                        @else
                                            <span class="badge bg-danger mb-1">Ditolak</span>
                                            <div class="small text-danger">{{ $item->catatan_admin }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <!-- Tombol Terima / ACC -->
                                            <button type="button"
                                                    class="btn btn-sm btn-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalApprove{{ $item->id }}"
                                                    title="Terima / ACC Surat">
                                                <i class="ti ti-check me-1"></i>ACC
                                            </button>

                                            <!-- Tombol Tolak -->
                                            <button type="button"
                                                    class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalReject{{ $item->id }}"
                                                    title="Tolak Permohonan">
                                                <i class="ti ti-x me-1"></i>Tolak
                                            </button>

                                            @if ($item->status === 'diterima')
                                                <a href="{{ route('layanan.surat.download', $item->id) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-info text-white"
                                                   title="Lihat / Cetak Surat">
                                                    <i class="ti ti-printer"></i>
                                                </a>
                                            @endif

                                            <!-- Tombol Hapus -->
                                            <form id="del-permohonan-{{ $item->id }}"
                                                  action="{{ route('admin.permohonan-surat.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @method('delete')
                                                @csrf
                                                <button type="button"
                                                        class="btn btn-sm btn-danger swal-confirm"
                                                        data-form="del-permohonan-{{ $item->id }}"
                                                        title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal ditempatkan di luar tabel DataTables agar tidak mengganggu pencarian/pagination/z-index --}}
@foreach ($permohonans as $item)
    <!-- Modal ACC / Terima Surat -->
    @php
        $modalExtras = \App\Models\SuratTemplate::formatExtraSummary($item->data_tambahan);
    @endphp
    <div class="modal fade" id="modalApprove{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog {{ !empty($modalExtras) ? 'modal-lg' : '' }}">
            <div class="modal-content">
                <form action="{{ route('admin.permohonan-surat.approve', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title text-white">Verifikasi &amp; Setujui (ACC) Permohonan Surat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-3 bg-light rounded border">
                            <div class="row g-1 small">
                                <div class="col-md-6"><strong>Pemohon:</strong> {{ $item->nama }}</div>
                                <div class="col-md-6"><strong>NIK:</strong> {{ $item->nik }}</div>
                                <div class="col-md-12"><strong>Alamat:</strong> Kp. {{ $item->kepunduhan }} RT {{ $item->rt }} / RW {{ $item->rw }}, {{ $item->desa }}</div>
                                <div class="col-md-12"><strong>Jenis Surat:</strong> <span class="text-primary fw-semibold">{{ $item->jenis_surat }}</span></div>
                                <div class="col-md-12"><strong>Keperluan:</strong> {{ $item->keperluan }}</div>
                                @if ($item->lampiran)
                                    @php
                                        $accLampExt  = strtolower(pathinfo($item->lampiran, PATHINFO_EXTENSION));
                                        $accLampSlug = 'Lampiran_' . $item->id . '_' . \Illuminate\Support\Str::slug($item->nama ?: 'warga', '_') . ($accLampExt ? '.' . $accLampExt : '');
                                        $accLampUrl  = route('layanan.permohonan.lampiran', ['id' => $item->id, 'filename' => $accLampSlug], false);
                                    @endphp
                                    <div class="col-md-12 mt-1">
                                        <strong>Berkas Lampiran:</strong>
                                        <a href="{{ $accLampUrl }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-primary py-0 px-2 ms-1">
                                            <i class="ti ti-external-link me-1"></i>Buka Berkas
                                        </a>
                                        <a href="{{ $accLampUrl }}?download=1" class="btn btn-xs btn-outline-secondary py-0 px-2 ms-1">
                                            <i class="ti ti-download me-1"></i>Download
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if (!empty($modalExtras))
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary mb-2">
                                    <i class="ti ti-list-details me-1"></i>Rincian Isian Khusus dari Warga
                                </label>
                                <div class="table-responsive border rounded">
                                    <table class="table table-sm table-striped mb-0 small">
                                        <tbody>
                                            @foreach ($modalExtras as $label => $val)
                                                <tr>
                                                    <td class="fw-semibold text-muted" style="width: 38%;">{{ $label }}</td>
                                                    <td>{{ $val }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Surat Resmi <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nomor_surat"
                                   class="form-control"
                                   value="{{ $item->nomor_surat ?: \App\Models\SuratTemplate::defaultNomorSurat($item->jenis_surat, $item->id) }}"
                                   placeholder="Contoh: 474.4 / 001 / Ds / 2026"
                                   required>
                            <small class="text-muted">Nomor surat ini akan tercetak otomatis pada file surat resmi yang diunduh warga.</small>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold">Pesan / Catatan untuk Warga (Opsional)</label>
                            <textarea name="catatan_admin"
                                      class="form-control"
                                      rows="2"
                                      placeholder="Contoh: Surat telah disetujui, silakan unduh file surat atau ambil fisik di Kantor Desa.">{{ $item->status === 'diterima' ? $item->catatan_admin : 'Surat Anda telah disetujui (ACC). Anda dapat langsung mengunduh file surat atau mengambil fisik surat di Kantor Desa.' }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="ti ti-check me-1"></i>Simpan &amp; ACC Surat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tolak Surat -->
    <div class="modal fade" id="modalReject{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.permohonan-surat.reject', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white">Tolak Permohonan Surat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-2 bg-light rounded border">
                            <div><strong>Pemohon:</strong> {{ $item->nama }} ({{ $item->nik }})</div>
                            <div><strong>Jenis Surat:</strong> {{ $item->jenis_surat }}</div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="catatan_admin"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tuliskan alasan penolakan agar warga dapat memperbaiki pengajuannya..."
                                      required>{{ $item->status === 'ditolak' ? $item->catatan_admin : '' }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-semibold">
                            <i class="ti ti-x me-1"></i>Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($item->lampiran)
        @php
            $mLampExt  = strtolower(pathinfo($item->lampiran, PATHINFO_EXTENSION));
            $mLampSlug = 'Lampiran_' . $item->id . '_' . \Illuminate\Support\Str::slug($item->nama ?: 'warga', '_') . ($mLampExt ? '.' . $mLampExt : '');
            $mLampUrl  = route('layanan.permohonan.lampiran', ['id' => $item->id, 'filename' => $mLampSlug], false);
            $isImage   = in_array($mLampExt, ['jpg', 'jpeg', 'png', 'webp'], true);
        @endphp
        <!-- Modal Preview Berkas Lampiran -->
        <div class="modal fade modal-lampiran-preview" id="modalLampiran{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lampiran-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <div class="text-truncate pe-2">
                            <h6 class="modal-title text-white mb-0 fw-semibold text-truncate">
                                <i class="ti ti-paperclip me-1"></i>Berkas Lampiran &mdash; {{ $item->nama }}
                            </h6>
                            <small class="text-white-50">{{ $item->jenis_surat }} ({{ strtoupper($mLampExt ?: 'FILE') }})</small>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button"
                                    class="btn btn-sm btn-light bg-opacity-25 border-0 text-dark py-1 px-2 btn-toggle-expand-lampiran"
                                    title="Perbesar / Kembalikan Ukuran">
                                <i class="ti ti-arrows-maximize"></i>
                            </button>
                            <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body">
                        @if ($isImage)
                            <div class="lampiran-img-stage">
                                <img data-src="{{ $mLampUrl }}"
                                     src=""
                                     alt="Lampiran {{ $item->nama }}"
                                     class="lazy-lampiran-media">
                            </div>
                        @else
                            <iframe data-src="{{ $mLampUrl }}#navpanes=0&view=FitH"
                                    src="about:blank"
                                    title="Lampiran {{ $item->nama }}"
                                    class="lampiran-pdf-frame lazy-lampiran-media"></iframe>
                        @endif
                    </div>
                    <div class="modal-footer justify-content-between flex-wrap gap-2">
                        <span class="small text-muted text-truncate" style="max-width: 45%;">{{ $mLampSlug }}</span>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $mLampUrl }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm fw-semibold">
                                <i class="ti ti-external-link me-1"></i>Buka di Tab Baru
                            </a>
                            <a href="{{ $mLampUrl }}?download=1" class="btn btn-success btn-sm fw-semibold">
                                <i class="ti ti-download me-1"></i>Download Berkas
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<script>
    $(document).ready(function () {
        $('#table_permohonan').DataTable();

        // Muat lampiran (PDF / Gambar) secara lazy saat modal dibuka agar halaman tetap cepat
        document.querySelectorAll('.modal-lampiran-preview').forEach(function (modalEl) {
            modalEl.addEventListener('show.bs.modal', function () {
                const media = this.querySelector('.lazy-lampiran-media');
                if (media && !media.getAttribute('data-loaded')) {
                    const url = media.getAttribute('data-src');
                    if (url) {
                        media.setAttribute('src', url);
                        media.setAttribute('data-loaded', '1');
                    }
                }
            });

            // Tombol perbesar / kembalikan ukuran modal
            const toggleBtn = modalEl.querySelector('.btn-toggle-expand-lampiran');
            const dialogEl  = modalEl.querySelector('.modal-lampiran-dialog');
            if (toggleBtn && dialogEl) {
                toggleBtn.addEventListener('click', function () {
                    const expanded = dialogEl.classList.toggle('is-expanded');
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = expanded ? 'ti ti-arrows-minimize' : 'ti ti-arrows-maximize';
                    }
                });
            }
        });
    });
</script>
@endsection
