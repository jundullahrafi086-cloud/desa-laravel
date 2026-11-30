@extends('admin.layouts.main')

@section('content')
<div class="row">
    <!-- Daftar Pengaduan Warga -->
    <div class="col-lg-12 d-flex align-items-stretch mb-4">
        <div class="card shadow-lg w-100">
            <div class="card-header bg-primary">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title fw-semibold text-white mb-0">Daftar Pengaduan Warga</h5>
                    </div>
                    <div class="col-6 text-end">
                        <a href="/kontak" type="button" class="btn btn-warning float-end" target="_blank">
                            Lihat Halaman Pengaduan
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="table_pengaduan" class="table display align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama & NIK</th>
                                <th>Alamat Warga</th>
                                <th>Jenis Pengaduan</th>
                                <th>Ditujukan Ke</th>
                                <th>Uraian</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduans as $item)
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
                                    <td><span class="badge bg-info text-dark">{{ $item->jenis_pengaduan }}</span></td>
                                    <td><span class="badge bg-success">{{ $item->ditujukan_ke }}</span></td>
                                    <td>{{ $item->isi_pengaduan ?: '-' }}</td>
                                    <td>
                                        @if ($item->bukti_pengaduan)
                                            <a href="{{ asset('storage/' . $item->bukti_pengaduan) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-file-check me-1"></i>Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form id="del-pengaduan-{{ $item->id }}"
                                              action="/admin/kontak/pengaduan/{{ $item->id }}"
                                              method="POST"
                                              class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <button type="button"
                                                    class="btn btn-sm btn-danger swal-confirm"
                                                    data-form="del-pengaduan-{{ $item->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengaturan Informasi Kontak Desa -->
    @if($kontak)
    <div class="col-lg-12 d-flex align-items-stretch">
      <div class="card shadow-lg w-100">
        <div class="card-header bg-primary">
            <div class="row align-items-center">
                <div class="col-12">
                    <h5 class="card-title fw-semibold text-white mb-0">Pengaturan Informasi Kontak Desa</h5>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-lg-8">
                    <iframe width="100%" height="360" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" id="gmap_canvas" src="https://maps.google.com/maps?width=520&amp;height=360&amp;hl=id&amp;q={{ urlencode($kontak->lokasi) }}&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                </div>
                <div class="col-lg-4">
                    <form method="POST" action="/admin/kontak/{{ $kontak->id }}">
                        @method('put')
                        @csrf

                        <div class="col">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Desa <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="email" id="email" value="{{ old('email', $kontak->email) }}">
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. HP / WhatsApp <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="no_hp" id="no_hp" value="{{ old('no_hp', $kontak->no_hp) }}">
                                @error('no_hp')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">Alamat Lengkap Kantor Desa <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="lokasi" id="lokasi" value="{{ old('lokasi', $kontak->lokasi) }}">
                                <i><small>Contoh : Desa Kertamukti, Kec. Ciawi, Kab. Tasikmalaya</small></i>
                                @error('lokasi')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary m-1 float-end">Update Kontak</button>
                   </form>
                </div>
            </div>
        </div>
      </div>
    </div>
    @endif
</div>

<script>
    $(document).ready(function () {
        $('#table_pengaduan').DataTable();
    });
</script>
@endsection
