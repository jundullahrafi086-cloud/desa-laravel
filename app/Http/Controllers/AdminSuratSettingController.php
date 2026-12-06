<?php

namespace App\Http\Controllers;

use App\Models\SuratSetting;
use App\Models\SuratTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminSuratSettingController extends Controller
{
    public function index()
    {
        $setting = SuratSetting::getCurrent();
        SuratTemplate::ensureDefaultsExist();
        $templates = SuratTemplate::orderBy('id', 'ASC')->get();

        return view('admin.pengaturan-surat.index', [
            'setting'   => $setting,
            'templates' => $templates,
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
            'kontak_kop'            => 'nullable|string|max:255',
            'paragraf_pembuka'      => 'required|string',
            'paragraf_penutup'      => 'required|string',
            'tempat_surat'          => 'required|string|max:100',
            'jabatan_penandatangan' => 'required|string|max:150',
            'nama_penandatangan'    => 'required|string|max:150',
            'nipd_penandatangan'    => 'nullable|string|max:100',
            'logo_kop'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'ttd_stempel'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'pemerintah_kabupaten.required'  => 'Nama Pemerintah Kabupaten wajib diisi!',
            'kecamatan.required'             => 'Nama Kecamatan wajib diisi!',
            'nama_desa.required'             => 'Nama Desa pada kop wajib diisi!',
            'alamat_kop.required'            => 'Alamat kantor desa pada kop wajib diisi!',
            'paragraf_pembuka.required'      => 'Paragraf pembuka default wajib diisi!',
            'paragraf_penutup.required'      => 'Paragraf penutup default wajib diisi!',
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
            'kontak_kop'            => $request->kontak_kop,
            'paragraf_pembuka'      => $request->paragraf_pembuka,
            'paragraf_penutup'      => $request->paragraf_penutup,
            'tempat_surat'          => $request->tempat_surat,
            'jabatan_penandatangan' => $request->jabatan_penandatangan,
            'nama_penandatangan'    => $request->nama_penandatangan,
            'nipd_penandatangan'    => $request->nipd_penandatangan,
            'ttd_stempel'           => $ttdPath,
        ]);

        return redirect('/admin/pengaturan-surat')
            ->with('active_tab', 'kop')
            ->with('success', 'Pengaturan Format & Kop Surat Desa berhasil diperbarui!');
    }

    public function updateTemplate(Request $request, $id)
    {
        SuratTemplate::ensureDefaultsExist();
        $template = SuratTemplate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'judul_surat'      => 'required|string|max:255',
            'kode_nomor'       => 'required|string|max:30',
            'paragraf_pembuka' => 'required|string',
            'paragraf_isi'     => 'required|string',
            'paragraf_penutup' => 'required|string',
        ], [
            'judul_surat.required'      => 'Judul resmi surat wajib diisi!',
            'kode_nomor.required'       => 'Kode klasifikasi nomor surat wajib diisi!',
            'paragraf_pembuka.required' => 'Paragraf pembuka wajib diisi!',
            'paragraf_isi.required'     => 'Paragraf isi khusus surat wajib diisi!',
            'paragraf_penutup.required' => 'Paragraf penutup wajib diisi!',
        ]);

        if ($validator->fails()) {
            return redirect('/admin/pengaturan-surat')
                ->with('active_tab', $template->kode_key)
                ->withErrors($validator)
                ->withInput();
        }

        $template->update([
            'judul_surat'      => $request->judul_surat,
            'kode_nomor'       => $request->kode_nomor,
            'paragraf_pembuka' => $request->paragraf_pembuka,
            'paragraf_isi'     => $request->paragraf_isi,
            'paragraf_penutup' => $request->paragraf_penutup,
        ]);

        return redirect('/admin/pengaturan-surat')
            ->with('active_tab', $template->kode_key)
            ->with('success', 'Isi redaksi "' . $template->nama_layanan . '" berhasil diperbarui!');
    }
}
