<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Berita;
use App\Models\Comment;
use App\Models\Pengaduan;
use App\Models\PermohonanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        PermohonanSurat::ensureTableExists();
        Pengaduan::ensureTableExists();

        $today = Carbon::today('Asia/Jakarta');
        $query = Berita::whereDate('updated_at', $today)->get();
        $viewsToday = $query->sum('views');

        $totalBerita         = Berita::count();
        $totalProduk         = Umkm::count();
        $totalSuratMenunggu  = PermohonanSurat::where('status', 'menunggu')->count();
        $totalPengaduan      = Pengaduan::count();
        $beritas             = Berita::orderBy('created_at', 'DESC')->take(10)->get();
        $komentars           = Comment::orderBy('created_at', 'DESC')->take(10)->get();

        return view('admin.dashboard', [
            'totalBerita'        => $totalBerita,
            'totalProduk'        => $totalProduk,
            'totalSuratMenunggu' => $totalSuratMenunggu,
            'totalPengaduan'     => $totalPengaduan,
            'viewsToday'         => $viewsToday,
            'beritas'            => $beritas,
            'komentars'          => $komentars,
        ]);
    }
}
