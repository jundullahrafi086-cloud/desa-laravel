<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/layanan';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        User::ensureWargaColumns();

        $rules = [
            'name'       => ['required', 'string', 'max:255'],
            'nik'        => ['required', 'digits:16'],
            'rt'         => ['required', 'string', 'max:10'],
            'rw'         => ['required', 'string', 'max:10'],
            'kepunduhan' => ['required', 'string', 'max:100'],
            'desa'       => ['required', 'string', 'max:100'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'   => ['required', 'string', 'min:5', 'confirmed'],
        ];

        $messages = [
            'name.required'       => 'Nama lengkap wajib diisi!',
            'nik.required'        => 'NIK wajib diisi!',
            'nik.digits'          => 'NIK harus berjumlah 16 digit angka!',
            'rt.required'         => 'Nomor RT wajib diisi!',
            'rw.required'         => 'Nomor RW wajib diisi!',
            'kepunduhan.required' => 'Kepunduhan / Dusun wajib dipilih!',
            'desa.required'       => 'Nama Desa wajib diisi!',
            'email.required'      => 'Alamat email wajib diisi!',
            'email.unique'        => 'Email ini sudah terdaftar, silakan gunakan email lain atau login!',
            'password.required'   => 'Password wajib diisi!',
            'password.min'        => 'Password minimal 5 karakter!',
            'password.confirmed'  => 'Konfirmasi password tidak cocok, silakan coba lagi!',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        User::ensureWargaColumns();

        return User::create([
            'name'       => $data['name'],
            'nik'        => $data['nik'],
            'rt'         => $data['rt'],
            'rw'         => $data['rw'],
            'kepunduhan' => $data['kepunduhan'],
            'desa'       => $data['desa'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => 'warga',
        ]);
    }

    protected function registered(Request $request, $user)
    {
        return redirect('/layanan')->with('success', 'Akun warga berhasil dibuat! Sekarang Anda dapat mengajukan permohonan surat dan memantau statusnya.');
    }
}
