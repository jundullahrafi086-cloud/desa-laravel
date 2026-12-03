<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WargaProfilController extends Controller
{
    public function index()
    {
        User::ensureWargaColumns();

        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect('/admin/profil');
        }

        return view('warga.profil', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        User::ensureWargaColumns();

        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
            'nik'        => 'required|digits:16',
            'no_hp'      => 'nullable|string|max:30',
            'rt'         => 'required|string|max:10',
            'rw'         => 'required|string|max:10',
            'kepunduhan' => 'required|string|max:100',
            'desa'       => 'required|string|max:100',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'name.required'       => 'Nama lengkap wajib diisi!',
            'email.required'      => 'Alamat email wajib diisi!',
            'email.email'         => 'Format email tidak valid!',
            'email.unique'        => 'Email ini sudah digunakan oleh akun lain!',
            'nik.required'        => 'NIK wajib diisi!',
            'nik.digits'          => 'NIK harus berjumlah 16 digit angka!',
            'rt.required'         => 'Nomor RT wajib diisi!',
            'rw.required'         => 'Nomor RW wajib diisi!',
            'kepunduhan.required' => 'Kepunduhan / Dusun wajib dipilih!',
            'desa.required'       => 'Nama Desa wajib diisi!',
            'foto.image'          => 'File foto profil harus berupa gambar!',
            'foto.mimes'          => 'Format foto harus JPG, JPEG, PNG, atau WEBP!',
            'foto.max'            => 'Ukuran foto maksimal 3 MB!',
        ]);

        if ($validator->fails()) {
            return redirect('/profil-warga')
                ->withErrors($validator)
                ->withInput();
        }

        $fotoPath = $user->foto;
        if ($request->boolean('hapus_foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = null;
        }

        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $file     = $request->file('foto');
            $fileName = 'warga-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('img-profil', $fileName, 'public');
        }

        $user->update([
            'name'       => $request->name,
            'email'      => $request->email,
            'nik'        => $request->nik,
            'no_hp'      => $request->no_hp,
            'rt'         => $request->rt,
            'rw'         => $request->rw,
            'kepunduhan' => $request->kepunduhan,
            'desa'       => $request->desa,
            'foto'       => $fotoPath,
        ]);

        return redirect('/profil-warga')->with('success', 'Profil dan alamat Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password'         => 'required|string|min:5|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi!',
            'password.required'         => 'Password baru wajib diisi!',
            'password.min'              => 'Password baru minimal 5 karakter!',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok!',
        ]);

        if ($validator->fails()) {
            return redirect('/profil-warga#ganti-password')
                ->withErrors($validator, 'passwordUpdate');
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect('/profil-warga#ganti-password')
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai!'], 'passwordUpdate');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/profil-warga#ganti-password')->with('password_success', 'Password akun Anda berhasil diubah!');
    }
}
