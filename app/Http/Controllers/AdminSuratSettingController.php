<?php

namespace App\Http\Controllers;

use App\Models\SuratSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminSuratSettingController extends Controller
{
    public function index()
    {
        $setting = SuratSetting::getCurrent();

        return view('admin.pengaturan-surat.index', [
            'setting' => $setting,
        ]);
    }

    public function update(Request $request)
    {
        $setting = SuratSetting::getCurrent();

        $validator = Validator::make($request->all(), [
            'pemerintah_kabupaten'  => 'required|string|max:255',
            'kecamatan'             => 'required|string|max:255',
            'nama_desa'             => 'required|string|max:255',
            'alamat_kop'            => 'required|string',
            'paragraf_pembuka'      => 'required|string',
            'paragraf_penutup'      => 'required|string',
            'tempat_surat'          => 'required|string|max:100',
            'jabatan_penandatangan' => 'required|string|max:150',
            'nama_penandatangan'    => 'required|string|max:150',
            'logo_kop'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'ttd_stempel'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'pemerintah_kabupaten.required'  => 'Nama Pemerintah Kabupaten wajib diisi!',
            'kecamatan.required'             => 'Nama Kecamatan wajib diisi!',
            'nama_desa.required'             => 'Nama Desa pada kop wajib diisi!',
            'alamat_kop.required'            => 'Alamat kantor desa pada kop wajib diisi!',
            'paragraf_pembuka.required'      => 'Paragraf pembuka surat wajib diisi!',
            'paragraf_penutup.required'      => 'Paragraf penutup surat wajib diisi!',
            'tempat_surat.required'          => 'Tempat penetapan surat wajib diisi!',
            'jabatan_penandatangan.required' => 'Jabatan penandatangan wajib diisi!',
            'nama_penandatangan.required'    => 'Nama pejabat penandatangan wajib diisi!',
            'logo_kop.image'                 => 'File logo kop harus berupa gambar!',
            'logo_kop.mimes'                 => 'Format logo kop harus JPG, JPEG, PNG, atau WEBP!',
            'logo_kop.max'                   => 'Ukuran logo kop maksimal 3 MB!',
            'ttd_stempel.image'              => 'File tanda tangan/stempel harus berupa gambar!',
            'ttd_stempel.mimes'              => 'Format tanda tangan/stempel harus JPG, JPEG, PNG, atau WEBP!',
            'ttd_stempel.max'                => 'Ukuran tanda tangan/stempel maksimal 3 MB!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $logoKopPath = $setting->logo_kop;
        if ($request->boolean('reset_logo_kop')) {
            if ($logoKopPath && str_starts_with($logoKopPath, 'img-kop-surat/') && Storage::disk('public')->exists($logoKopPath)) {
                Storage::disk('public')->delete($logoKopPath);
            }
            $logoKopPath = null;
        }

        if ($request->hasFile('logo_kop')) {
            if ($logoKopPath && str_starts_with($logoKopPath, 'img-kop-surat/') && Storage::disk('public')->exists($logoKopPath)) {
                Storage::disk('public')->delete($logoKopPath);
            }
            $file        = $request->file('logo_kop');
            $fileName    = 'logo-kop-' . time() . '.' . $file->getClientOriginalExtension();
            $logoKopPath = $file->storeAs('img-kop-surat', $fileName, 'public');
        }

        $ttdPath = $setting->ttd_stempel;
        if ($request->boolean('hapus_ttd')) {
            if ($ttdPath && Storage::disk('public')->exists($ttdPath)) {
                Storage::disk('public')->delete($ttdPath);
            }
            $ttdPath = null;
        }

        if ($request->hasFile('ttd_stempel')) {
            if ($ttdPath && Storage::disk('public')->exists($ttdPath)) {
                Storage::disk('public')->delete($ttdPath);
            }
            $file     = $request->file('ttd_stempel');
            $fileName = 'ttd-stempel-' . time() . '.' . $file->getClientOriginalExtension();
            $ttdPath  = $file->storeAs('img-kop-surat', $fileName, 'public');
        }

        $setting->update([
            'logo_kop'              => $logoKopPath,
            'pemerintah_kabupaten'  => $request->pemerintah_kabupaten,
            'kecamatan'             => $request->kecamatan,
            'nama_desa'             => $request->nama_desa,
            'alamat_kop'            => $request->alamat_kop,
            'paragraf_pembuka'      => $request->paragraf_pembuka,
            'paragraf_penutup'      => $request->paragraf_penutup,
            'tempat_surat'          => $request->tempat_surat,
            'jabatan_penandatangan' => $request->jabatan_penandatangan,
            'nama_penandatangan'    => $request->nama_penandatangan,
            'ttd_stempel'           => $ttdPath,
        ]);

        return redirect()->back()->with('success', 'Pengaturan Format & Kop Surat Desa berhasil diperbarui!');
    }
}
