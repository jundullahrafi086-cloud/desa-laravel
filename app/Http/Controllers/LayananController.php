<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\PermohonanSurat;
use App\Models\SuratSetting;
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

        $validator = Validator::make($request->all(), [
            'jenis_surat' => 'required|string|max:255',
            'nama'        => 'required|string|max:255',
            'nik'         => 'required|digits:16',
            'rt'          => 'required|string|max:10',
            'rw'          => 'required|string|max:10',
            'kepunduhan'  => 'required|string|max:100',
            'desa'        => 'required|string|max:100',
            'keperluan'   => 'required|string',
            'lampiran'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'jenis_surat.required' => 'Jenis layanan surat wajib dipilih!',
            'nama.required'        => 'Nama lengkap pemohon wajib diisi!',
            'nik.required'         => 'NIK wajib diisi!',
            'nik.digits'           => 'NIK harus berjumlah 16 digit angka!',
            'rt.required'          => 'Nomor RT wajib diisi!',
            'rw.required'          => 'Nomor RW wajib diisi!',
            'kepunduhan.required'  => 'Kepunduhan / Dusun wajib dipilih!',
            'desa.required'        => 'Nama Desa wajib diisi!',
            'keperluan.required'   => 'Keperluan pembuatan surat wajib diisi!',
            'lampiran.mimes'       => 'Format lampiran harus berupa JPG, JPEG, PNG, WEBP, atau PDF!',
            'lampiran.max'         => 'Ukuran file lampiran maksimal 5 MB!',
        ]);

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

        $layananModel = Layanan::where('layanan', $request->jenis_surat)->first();

        PermohonanSurat::create([
            'user_id'     => auth()->id(),
            'layanan_id'  => $layananModel?->id,
            'jenis_surat' => $request->jenis_surat,
            'nama'        => $request->nama,
            'nik'         => $request->nik,
            'rt'          => $request->rt,
            'rw'          => $request->rw,
            'kepunduhan'  => $request->kepunduhan,
            'desa'        => $request->desa,
            'keperluan'   => $request->keperluan,
            'lampiran'    => $lampiranPath,
            'status'      => 'menunggu',
            'notif_read'  => true,
        ]);

        // Sinkronkan identitas warga pada profil user jika belum lengkap
        $user = auth()->user();
        if ($user) {
            $user->update([
                'nik'        => $user->nik ?: $request->nik,
                'rt'         => $user->rt ?: $request->rt,
                'rw'         => $user->rw ?: $request->rw,
                'kepunduhan' => $user->kepunduhan ?: $request->kepunduhan,
                'desa'       => $user->desa ?: $request->desa,
            ]);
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

    public function showLampiran($id)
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

        $filePath = null;
        if (Storage::disk('local')->exists($permohonan->lampiran)) {
            $filePath = Storage::disk('local')->path($permohonan->lampiran);
        } elseif (Storage::disk('public')->exists($permohonan->lampiran)) {
            $filePath = Storage::disk('public')->path($permohonan->lampiran);
        }

        if (!$filePath || !is_file($filePath)) {
            abort(404);
        }

        return response()->file($filePath, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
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

        $setting = SuratSetting::getCurrent();

        return view('layanan.surat-pdf', [
            'permohonan' => $permohonan,
            'setting'    => $setting,
        ]);
    }
}
