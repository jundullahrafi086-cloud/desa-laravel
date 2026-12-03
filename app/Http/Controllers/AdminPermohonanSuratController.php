<?php

namespace App\Http\Controllers;

use App\Models\PermohonanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminPermohonanSuratController extends Controller
{
    public function index()
    {
        PermohonanSurat::ensureTableExists();

        $permohonans   = PermohonanSurat::orderBy('created_at', 'DESC')->get();
        $totalMenunggu = $permohonans->where('status', 'menunggu')->count();
        $totalDiterima = $permohonans->where('status', 'diterima')->count();
        $totalDitolak  = $permohonans->where('status', 'ditolak')->count();

        return view('admin.permohonan-surat.index', [
            'permohonans'   => $permohonans,
            'totalMenunggu' => $totalMenunggu,
            'totalDiterima' => $totalDiterima,
            'totalDitolak'  => $totalDitolak,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $permohonan = PermohonanSurat::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nomor_surat'   => 'required|string|max:150',
            'catatan_admin' => 'nullable|string',
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi untuk menyetujui (ACC) permohonan surat!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $permohonan->update([
            'nomor_surat'   => $request->nomor_surat,
            'status'        => 'diterima',
            'catatan_admin' => $request->catatan_admin ?: 'Surat Anda telah disetujui dan dapat diunduh melalui website atau diambil di Kantor Desa.',
            'notif_read'    => false,
        ]);

        return redirect()->back()->with('success', 'Permohonan surat atas nama ' . $permohonan->nama . ' berhasil DISETUJUI (ACC) dengan Nomor Surat: ' . $request->nomor_surat);
    }

    public function reject(Request $request, $id)
    {
        $permohonan = PermohonanSurat::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'catatan_admin' => 'required|string',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar warga mengetahui penyebabnya!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $permohonan->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'notif_read'    => false,
        ]);

        return redirect()->back()->with('success', 'Permohonan surat atas nama ' . $permohonan->nama . ' telah DITOLAK.');
    }

    public function destroy($id)
    {
        $permohonan = PermohonanSurat::findOrFail($id);

        if ($permohonan->lampiran) {
            if (Storage::disk('local')->exists($permohonan->lampiran)) {
                Storage::disk('local')->delete($permohonan->lampiran);
            }
            if (Storage::disk('public')->exists($permohonan->lampiran)) {
                Storage::disk('public')->delete($permohonan->lampiran);
            }
        }

        $permohonan->delete();

        return redirect()->back()->with('success', 'Data permohonan surat berhasil dihapus.');
    }
}
