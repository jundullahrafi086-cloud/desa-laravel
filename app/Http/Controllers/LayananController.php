<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\PermohonanSurat;
use App\Models\SuratSetting;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LayananController extends Controller
{
    public function index()
    {
        PermohonanSurat::ensureTableExists();

        $layanans = Layanan::orderBy('id', 'ASC')->get();
        $riwayatPermohonan = collect();

        if (auth()->check()) {
            $riwayatPermohonan = PermohonanSurat::where('user_id', auth()->id())
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        return view('layanan.index', [
            'layanans'          => $layanans,
            'riwayatPermohonan' => $riwayatPermohonan,
        ]);
    }

    public function store(Request $request)
    {
        PermohonanSurat::ensureTableExists();

        $kodeKey = SuratTemplate::detectKodeKey($request->jenis_surat);

        $rules = [
            'jenis_surat' => 'required|string|max:255',
            'nama'        => 'required|string|max:255',
            'nik'         => 'required|digits:16',
            'rt'          => 'required|string|max:10',
            'rw'          => 'required|string|max:10',
            'kepunduhan'  => 'required|string|max:100',
            'desa'        => 'required|string|max:100',
            'keperluan'   => 'required|string',
            'lampiran'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ];

        $messages = [
            'jenis_surat.required'          => 'Jenis layanan surat wajib dipilih!',
            'nama.required'                 => 'Nama lengkap pemohon wajib diisi!',
            'nik.required'                  => 'NIK wajib diisi!',
            'nik.digits'                    => 'NIK harus berjumlah 16 digit angka!',
            'rt.required'                   => 'Nomor RT wajib diisi!',
            'rw.required'                   => 'Nomor RW wajib diisi!',
            'kepunduhan.required'           => 'Kepunduhan / Dusun wajib dipilih!',
            'desa.required'                 => 'Nama Desa wajib diisi!',
            'keperluan.required'            => 'Keperluan pembuatan surat wajib diisi!',
            'lampiran.mimes'                => 'Format lampiran harus berupa JPG, JPEG, PNG, WEBP, atau PDF!',
            'lampiran.max'                  => 'Ukuran file lampiran maksimal 5 MB!',
            // Pesan khusus tiap jenis surat
            'tempat_lahir.required'         => 'Tempat lahir wajib diisi!',
            'tanggal_lahir.required'        => 'Tanggal lahir wajib diisi!',
            'jenis_kelamin.required'        => 'Jenis kelamin wajib dipilih!',
            'agama.required'                => 'Agama wajib dipilih!',
            'status_perkawinan.required'    => 'Status perkawinan wajib dipilih!',
            'pekerjaan.required'            => 'Pekerjaan wajib diisi!',
            'bentuk_perusahaan.required'    => 'Bentuk perusahaan / usaha wajib dipilih!',
            'alamat_perusahaan.required'    => 'Alamat tempat usaha / perusahaan wajib diisi!',
            'bidang_usaha.required'         => 'Bidang usaha wajib dipilih!',
            'jenis_dagang_utama.required'   => 'Jenis dagang / jasa utama & nama usaha wajib diisi!',
            'keadaan_usaha.required'        => 'Keadaan usaha saat ini wajib dipilih!',
            'status_ktp.required'           => 'Status KTP-Elektronik wajib dipilih!',
            'peruntukan_sktm.required'      => 'Peruntukan SKTM wajib dipilih!',
            'instansi_tujuan.required'      => 'Nama sekolah / kampus / RS tujuan wajib diisi!',
            'nama_orang_tua.required'       => 'Nama orang tua / kepala keluarga wajib diisi!',
            'jenis_pengurusan_kk.required'  => 'Jenis pengurusan KK / KTP-el wajib dipilih!',
            'status_sebelum_nikah.required' => 'Status perkawinan sebelum menikah wajib dipilih!',
            'nama_ayah.required'            => 'Nama ayah kandung wajib diisi!',
            'nama_ibu.required'             => 'Nama ibu kandung wajib diisi!',
            'nama_calon_pasangan.required'  => 'Nama calon pasangan wajib diisi!',
            'kua_tujuan.required'           => 'KUA tujuan wajib diisi!',
            'jenis_peristiwa.required'      => 'Jenis peristiwa (Kelahiran / Kematian) wajib dipilih!',
            'nama_subjek.required'          => 'Nama bayi / almarhum(ah) wajib diisi!',
            'jk_subjek.required'            => 'Jenis kelamin bayi / almarhum(ah) wajib dipilih!',
            'tanggal_kejadian.required'     => 'Tanggal kejadian wajib diisi!',
            'tempat_kejadian.required'      => 'Tempat kejadian wajib diisi!',
            'keterangan_peristiwa.required' => 'Nama orang tua / usia & penyebab wajib diisi!',
            'hubungan_pelapor.required'     => 'Hubungan pelapor wajib diisi!',
            'kepolisian_tujuan.required'    => 'Kepolisian tujuan SKCK wajib diisi!',
        ];

        $extraKeys = [];

        if ($kodeKey === 'sku') {
            $rules += [
                'bentuk_perusahaan'  => 'required|string|max:100',
                'npwp'               => 'nullable|string|max:50',
                'alamat_perusahaan'  => 'required|string|max:255',
                'bidang_usaha'       => 'required|string|max:100',
                'jenis_dagang_utama' => 'required|string|max:255',
                'keadaan_usaha'      => 'required|string|max:100',
            ];
            $extraKeys = ['bentuk_perusahaan', 'npwp', 'alamat_perusahaan', 'bidang_usaha', 'jenis_dagang_utama', 'keadaan_usaha'];
        } elseif ($kodeKey === 'domisili') {
            $rules += [
                'tempat_lahir'         => 'required|string|max:100',
                'tanggal_lahir'        => 'required|date',
                'jenis_kelamin'        => 'required|string|max:30',
                'agama'                => 'required|string|max:40',
                'status_perkawinan'    => 'required|string|max:40',
                'pekerjaan'            => 'required|string|max:100',
                'status_ktp'           => 'required|string|max:150',
                'alamat_tujuan_pindah' => 'nullable|string|max:255',
            ];
            $extraKeys = ['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan', 'status_ktp', 'alamat_tujuan_pindah'];
        } elseif ($kodeKey === 'sktm') {
            $rules += [
                'tempat_lahir'        => 'required|string|max:100',
                'tanggal_lahir'       => 'required|date',
                'jenis_kelamin'       => 'required|string|max:30',
                'agama'               => 'required|string|max:40',
                'pekerjaan'           => 'required|string|max:100',
                'peruntukan_sktm'     => 'required|string|max:120',
                'instansi_tujuan'     => 'required|string|max:200',
                'nama_orang_tua'      => 'required|string|max:150',
                'penghasilan_bulanan' => 'nullable|string|max:100',
            ];
            $extraKeys = ['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'pekerjaan', 'peruntukan_sktm', 'instansi_tujuan', 'nama_orang_tua', 'penghasilan_bulanan'];
        } elseif ($kodeKey === 'kk_ktp') {
            $rules += [
                'tempat_lahir'        => 'required|string|max:100',
                'tanggal_lahir'       => 'required|date',
                'jenis_kelamin'       => 'required|string|max:30',
                'agama'               => 'required|string|max:40',
                'status_perkawinan'   => 'required|string|max:40',
                'pekerjaan'           => 'required|string|max:100',
                'jenis_pengurusan_kk' => 'required|string|max:150',
                'nomor_kk'            => 'nullable|string|max:25',
            ];
            $extraKeys = ['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan', 'jenis_pengurusan_kk', 'nomor_kk'];
        } elseif ($kodeKey === 'nikah') {
            $rules += [
                'tempat_lahir'         => 'required|string|max:100',
                'tanggal_lahir'        => 'required|date',
                'jenis_kelamin'        => 'required|string|max:30',
                'agama'                => 'required|string|max:40',
                'pekerjaan'            => 'required|string|max:100',
                'status_sebelum_nikah' => 'required|string|max:40',
                'nama_ayah'            => 'required|string|max:150',
                'nama_ibu'             => 'required|string|max:150',
                'nama_calon_pasangan'  => 'required|string|max:150',
                'kua_tujuan'           => 'required|string|max:150',
                'rencana_tgl_nikah'    => 'nullable|date',
            ];
            $extraKeys = ['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'pekerjaan', 'status_sebelum_nikah', 'nama_ayah', 'nama_ibu', 'nama_calon_pasangan', 'kua_tujuan', 'rencana_tgl_nikah'];
        } elseif ($kodeKey === 'kelahiran_kematian') {
            $rules += [
                'jenis_peristiwa'      => 'required|string|max:60',
                'nama_subjek'          => 'required|string|max:150',
                'jk_subjek'            => 'required|string|max:30',
                'tanggal_kejadian'     => 'required|date',
                'jam_kejadian'         => 'nullable|string|max:30',
                'tempat_kejadian'      => 'required|string|max:200',
                'keterangan_peristiwa' => 'required|string|max:255',
                'hubungan_pelapor'     => 'required|string|max:100',
            ];
            $extraKeys = ['jenis_peristiwa', 'nama_subjek', 'jk_subjek', 'tanggal_kejadian', 'jam_kejadian', 'tempat_kejadian', 'keterangan_peristiwa', 'hubungan_pelapor'];
        } elseif ($kodeKey === 'skck') {
            $rules += [
                'tempat_lahir'      => 'required|string|max:100',
                'tanggal_lahir'     => 'required|date',
                'jenis_kelamin'     => 'required|string|max:30',
                'agama'             => 'required|string|max:40',
                'status_perkawinan' => 'required|string|max:40',
                'pekerjaan'         => 'required|string|max:100',
                'kepolisian_tujuan' => 'required|string|max:150',
            ];
            $extraKeys = ['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan', 'kepolisian_tujuan'];
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect('/layanan#form-pengajuan')
                ->withErrors($validator)
                ->withInput();
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $file         = $request->file('lampiran');
            $extension    = $file->getClientOriginalExtension();
            $fileName     = 'lampiran-' . time() . '-' . uniqid() . '.' . $extension;
            $lampiranPath = $file->storeAs('private/lampiran-surat', $fileName, 'local');
        }

        $dataTambahan = [];
        foreach ($extraKeys as $k) {
            $val = $request->input($k);
            if ($val !== null && trim((string) $val) !== '') {
                $dataTambahan[$k] = trim((string) $val);
            }
        }
        if ($kodeKey === 'sku' && empty($dataTambahan['npwp'])) {
            $dataTambahan['npwp'] = '-';
        }

        $layananModel = Layanan::where('layanan', $request->jenis_surat)->first();

        PermohonanSurat::create([
            'user_id'       => auth()->id(),
            'layanan_id'    => $layananModel?->id,
            'jenis_surat'   => $request->jenis_surat,
            'nama'          => $request->nama,
            'nik'           => $request->nik,
            'rt'            => $request->rt,
            'rw'            => $request->rw,
            'kepunduhan'    => $request->kepunduhan,
            'desa'          => $request->desa,
            'keperluan'     => $request->keperluan,
            'data_tambahan' => !empty($dataTambahan) ? $dataTambahan : null,
            'lampiran'      => $lampiranPath,
            'status'        => 'menunggu',
            'notif_read'    => true,
        ]);

        // Sinkronkan identitas & biodata warga pada profil user agar otomatis terisi di pengajuan berikutnya
        $user = auth()->user();
        if ($user) {
            $userUpdate = [
                'nik'        => $user->nik ?: $request->nik,
                'rt'         => $user->rt ?: $request->rt,
                'rw'         => $user->rw ?: $request->rw,
                'kepunduhan' => $user->kepunduhan ?: $request->kepunduhan,
                'desa'       => $user->desa ?: $request->desa,
            ];
            foreach (['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_perkawinan', 'pekerjaan'] as $bioCol) {
                if (!empty($dataTambahan[$bioCol])) {
                    $userUpdate[$bioCol] = $dataTambahan[$bioCol];
                }
            }
            $user->update($userUpdate);
        }

        return redirect('/layanan#riwayat-pengajuan')->with('success', 'Permohonan surat Anda berhasil dikirim dan sedang menunggu verifikasi Admin Desa.');
    }

    public function markNotificationsRead()
    {
        PermohonanSurat::ensureTableExists();

        PermohonanSurat::where('user_id', auth()->id())
            ->where('notif_read', false)
            ->update(['notif_read' => true]);

        return redirect('/layanan#riwayat-pengajuan');
    }

    public function showLampiran(Request $request, $id, $filename = null)
    {
        PermohonanSurat::ensureTableExists();

        $permohonan = PermohonanSurat::findOrFail($id);
        $user       = auth()->user();

        if (!$user->isAdmin() && (int) $permohonan->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses lampiran ini.');
        }

        if (!$permohonan->lampiran) {
            abort(404);
        }

        $cleanPath = ltrim(str_replace('\\', '/', $permohonan->lampiran), '/');

        $filePath = null;
        if (Storage::disk('local')->exists($cleanPath)) {
            $filePath = Storage::disk('local')->path($cleanPath);
        } elseif (Storage::disk('public')->exists($cleanPath)) {
            $filePath = Storage::disk('public')->path($cleanPath);
        } elseif (is_file(storage_path('app/' . $cleanPath))) {
            $filePath = storage_path('app/' . $cleanPath);
        } elseif (is_file(storage_path('app/public/' . $cleanPath))) {
            $filePath = storage_path('app/public/' . $cleanPath);
        }

        if (!$filePath || !is_file($filePath)) {
            abort(404, 'File lampiran tidak ditemukan di server.');
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeMap = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
        ];
        $mimeType = $mimeMap[$ext] ?? (@mime_content_type($filePath) ?: 'application/octet-stream');

        $safeSlug     = \Illuminate\Support\Str::slug($permohonan->nama ?: 'warga', '_');
        $downloadName = 'Lampiran_' . $permohonan->id . '_' . $safeSlug . ($ext ? '.' . $ext : '');

        if ($request->boolean('download')) {
            $response = response()->download($filePath, $downloadName, [
                'Content-Type'           => $mimeType,
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } else {
            $response = response()->file($filePath, [
                'Content-Type'           => $mimeType,
                'Content-Disposition'    => 'inline; filename="' . $downloadName . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        $response->setPrivate();
        $response->setMaxAge(60);
        $response->headers->addCacheControlDirective('must-revalidate', true);

        return $response;
    }

    public function downloadSurat($id)
    {
        PermohonanSurat::ensureTableExists();

        $permohonan = PermohonanSurat::findOrFail($id);
        $user       = auth()->user();

        if (!$user->isAdmin() && (int) $permohonan->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses file surat ini.');
        }

        if ($permohonan->status !== 'diterima') {
            return redirect('/layanan#riwayat-pengajuan')
                ->with('error', 'Surat hanya dapat diunduh setelah disetujui (ACC) oleh Admin Desa.');
        }

        // Tandai notifikasi sebagai sudah dibaca saat warga membuka/mengunduh surat
        if ((int) $permohonan->user_id === (int) $user->id && !$permohonan->notif_read) {
            $permohonan->update(['notif_read' => true]);
        }

        $setting  = SuratSetting::getCurrent();
        $template = SuratTemplate::resolveContent($permohonan->jenis_surat, $setting);

        return view('layanan.surat-pdf', [
            'permohonan' => $permohonan,
            'setting'    => $setting,
            'template'   => $template,
        ]);
    }
}
