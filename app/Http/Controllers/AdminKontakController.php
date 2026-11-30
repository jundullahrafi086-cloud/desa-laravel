<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminKontakController extends Controller
{
    public function index()
    {
        Pengaduan::ensureTableExists();

        return view('admin.kontak.index', [
            'kontak'     => Kontak::first(),
            'pengaduans' => Pengaduan::orderBy('created_at', 'DESC')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $kontak = Kontak::find($id);
        $validator = Validator::make($request->all(), [
            'lokasi'    => 'required',
            'email'     => 'required|email:rfc,dns',
            'no_hp'     => 'required'
        ], [
            'lokasi.required'   => 'Wajib menambahkan lokasi desa !',
            'email.required'    => 'Wajib menambahkan email desa !',
            'email.email'       => 'Format Email yang benar dibutuhkan !',
            'no_hp.required'    => 'Wajib menambahkan nomor hp !'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $kontak->update([
            'lokasi'    => $request->lokasi,
            'email'     => $request->email,
            'no_hp'     => $request->no_hp,
        ]);

        return redirect()->back()->with('success', 'Berhasil memperbarui data kontak desa');
    }

    public function destroyPengaduan($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->bukti_pengaduan && Storage::disk('public')->exists($pengaduan->bukti_pengaduan)) {
            Storage::disk('public')->delete($pengaduan->bukti_pengaduan);
        }

        $pengaduan->delete();

        return redirect()->back()->with('success', 'Data pengaduan warga berhasil dihapus.');
    }
}
