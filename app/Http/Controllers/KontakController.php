<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak.index', [
            'kontak' => Kontak::first()
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'            => 'required|string|max:255',
            'nik'             => 'required|digits:16',
            'rt'              => 'required|string|max:10',
            'rw'              => 'required|string|max:10',
            'kepunduhan'      => 'required|string|max:100',
            'desa'            => 'required|string|max:100',
            'jenis_pengaduan' => 'required|string|max:150',
            'ditujukan_ke'    => 'required|string|max:150',
            'isi_pengaduan'   => 'nullable|string',
            'bukti_pengaduan' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'nama.required'            => 'Nama lengkap wajib diisi!',
            'nik.required'             => 'NIK wajib diisi!',
            'nik.digits'               => 'NIK harus berjumlah 16 digit angka!',
            'rt.required'              => 'Nomor RT wajib diisi!',
            'rw.required'              => 'Nomor RW wajib diisi!',
            'kepunduhan.required'      => 'Kepunduhan / Dusun wajib dipilih atau diisi!',
            'desa.required'            => 'Nama Desa wajib diisi!',
            'jenis_pengaduan.required' => 'Jenis pengaduan wajib dipilih!',
            'ditujukan_ke.required'    => 'Tujuan pengaduan wajib dipilih!',
            'bukti_pengaduan.mimes'    => 'Format bukti pengaduan harus berupa JPG, JPEG, PNG, WEBP, atau PDF!',
            'bukti_pengaduan.max'      => 'Ukuran file bukti pengaduan maksimal 5 MB!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_pengaduan')) {
            $file      = $request->file('bukti_pengaduan');
            $extension = $file->getClientOriginalExtension();
            $fileName  = 'pengaduan-' . time() . '-' . uniqid() . '.' . $extension;
            $buktiPath = $file->storeAs('private/bukti-pengaduan', $fileName, 'local');
        }

        Pengaduan::ensureTableExists();

        Pengaduan::create([
            'nama'            => $request->nama,
            'nik'             => $request->nik,
            'rt'              => $request->rt,
            'rw'              => $request->rw,
            'kepunduhan'      => $request->kepunduhan,
            'desa'            => $request->desa,
            'jenis_pengaduan' => $request->jenis_pengaduan,
            'ditujukan_ke'    => $request->ditujukan_ke,
            'isi_pengaduan'   => $request->isi_pengaduan,
            'bukti_pengaduan' => $buktiPath,
        ]);

        return redirect()->back()->with('success', 'Pengaduan Anda berhasil dikirim dan telah tersimpan di sistem Pemerintah Desa. Terima kasih atas laporan Anda.');
    }
}
