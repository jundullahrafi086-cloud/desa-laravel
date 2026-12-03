<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        User::ensureWargaColumns();

        if (function_exists('alert')) {
            alert()->toast('Selamat datang, ' . $user->name, 'success');
        }

        if ($user->isAdmin()) {
            return redirect('/dashboard');
        }

        return redirect('/layanan')->with('success', 'Selamat datang, ' . $user->name . '! Silakan pilih layanan surat yang ingin diajukan.');
    }
}
