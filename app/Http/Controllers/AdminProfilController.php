<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminProfilController extends Controller
{
    public function index()
    {
        return view('admin.profil.index', [
            'profil' => auth()->user() ?? User::where('role', 'admin')->first() ?? User::first(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'name.required'  => 'Wajib menambahkan nama anda !',
            'email.required' => 'Wajib menambahkan email untuk login !',
            'email.email'    => 'Gunakan format email yang sah !',
            'email.unique'   => 'Email ini sudah digunakan oleh akun lain !',
            'foto.image'     => 'File foto profil harus berupa gambar !',
            'foto.mimes'     => 'Format foto harus JPG, JPEG, PNG, atau WEBP !',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $foto = $user->foto;
        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path      = 'img-profil';
            $file      = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $fileName  = uniqid() . '.' . $extension;
            $foto      = $file->storeAs($path, $fileName, 'public');
        }

        $user->update([
            'foto'  => $foto,
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/admin/profil')->with('success', 'Berhasil memperbarui profil');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'passwordNew'      => 'required|min:5|same:confirmPassword',
        ], [
            'current_password.required' => 'Masukkan Password saat ini !',
            'passwordNew.required'      => 'Masukkan Password baru !',
            'passwordNew.min'           => 'Password baru minimal 5 karakter !',
            'passwordNew.same'          => 'Konfirmasi password tidak sama !',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('passwordNew', 'confirmPassword'));
        }

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama salah !'])
                ->withInput($request->only('passwordNew', 'confirmPassword'));
        }

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->passwordNew),
        ]);

        Auth::logout();

        return redirect()->route('login')
            ->with('password-success', 'Berhasil Memperbarui Password. Silakan masuk kembali dengan password baru.');
    }
}
