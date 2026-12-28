<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class PpicController extends Controller
{
    public function dashboard()
    {
        $total = DB::table('pesanan')->count();
        $prioritas = DB::table('pesanan')
            ->where('kategori', 'Prioritas')
            ->whereNotIn('status', ['Selesai', 'Dibatalkan'])
            ->count();
        $reguler = DB::table('pesanan')
            ->where('kategori', 'Reguler')
            ->whereNotIn('status', ['Selesai', 'Dibatalkan'])
            ->count();
        $antrean = DB::table('v_antrean')->count();
        return view('ppic.dashboard', compact(
            'total',
            'prioritas',
            'reguler',
            'antrean'
        ));
    }

    public function antrean()
    {
        $data = DB::table('v_antrean')->get();
        return view('ppic.antrean', compact('data'));
    }
}