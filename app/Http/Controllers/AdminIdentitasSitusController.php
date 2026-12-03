<?php

namespace App\Http\Controllers;

use App\Models\Situs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminIdentitasSitusController extends Controller
{
    public function index()
    {
        return view('admin.identitas-situs.index', [
            'situs' => Situs::first()
        ]);
    }

    public function update(Request $request, $id)
    {
        $situs = Situs::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'logo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'nm_desa'       => 'required',
            'kecamatan'     => 'required',
            'kabupaten'     => 'required',
            'provinsi'      => 'required',
            'kode_pos'      => 'required',
        ], [
            'logo.image'         => 'File logo harus berupa gambar !',
            'logo.mimes'         => 'Format logo yang diizinkan: JPG, JPEG, PNG, atau WEBP !',
            'logo.max'           => 'Ukuran logo maksimal 3 MB !',
            'nm_desa.required'   => 'Wajib menambahkan nama desa !',
            'kecamatan.required' => 'Wajib menambahkan kecamatan !',
            'kabupaten.required' => 'Wajib menambahkan kabupaten !',
            'provinsi.required'  => 'Wajib menambahkan provinsi !',
            'kode_pos.required'  => 'Wajib menambahkan kode pos !',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $logo = $situs->logo;
        if ($request->hasFile('logo')) {
            if ($situs->logo && Storage::disk('public')->exists($situs->logo)) {
                Storage::disk('public')->delete($situs->logo);
            }
            $path      = 'img-logo';
            $file      = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $fileName  = uniqid() . '.' . $extension;
            $logo      = $file->storeAs($path, $fileName, 'public');
        }

        $situs->update([
            'logo'       => $logo,
            'nm_desa'    => $request->nm_desa,
            'kecamatan'  => $request->kecamatan,
            'kabupaten'  => $request->kabupaten,
            'provinsi'   => $request->provinsi,
            'kode_pos'   => $request->kode_pos,
        ]);

        return redirect('/admin/identitas-situs')->with('success', 'Berhasil memperbarui identitas situs');
    }
}
