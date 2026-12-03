@extends('admin.layouts.main')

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
                                        <small class="text-muted">Keperluan: {{ $item->keperluan }}</small>
                                    </td>
                                    <td>
                                        @if ($item->lampiran)
                                            <a href="{{ route('layanan.permohonan.lampiran', $item->id) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-paperclip me-1"></i>Lihat Berkas
                                            </a>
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
    <div class="modal fade" id="modalApprove{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.permohonan-surat.approve', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title text-white">Setujui (ACC) Permohonan Surat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-2 bg-light rounded border">
                            <div><strong>Pemohon:</strong> {{ $item->nama }} ({{ $item->nik }})</div>
                            <div><strong>Jenis Surat:</strong> {{ $item->jenis_surat }}</div>
                            <div><strong>Keperluan:</strong> {{ $item->keperluan }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Surat Resmi <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nomor_surat"
                                   class="form-control"
                                   value="{{ $item->nomor_surat ?: ('474 / ' . str_pad($item->id, 3, '0', STR_PAD_LEFT) . ' / Ds.Ktm / ' . date('Y')) }}"
                                   placeholder="Contoh: 474 / 001 / Ds.Ktm / 2026"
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
@endforeach

<script>
    $(document).ready(function () {
        $('#table_permohonan').DataTable();
    });
</script>
@endsection
