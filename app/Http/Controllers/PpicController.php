<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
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

public function antrean(Request $r)
{
    $q = DB::table('v_antrean as a')
        ->leftJoin('detail_pesanan as d', 'd.id_pesanan', '=', 'a.id_pesanan')
        ->leftJoin('produk as pr', 'pr.id_produk', '=', 'd.id_produk')
        ->select(
            'a.*',
            'pr.nama as nama_produk',
            'd.jumlah'
        );

    if (in_array($r->kategori, ['Prioritas', 'Reguler'])) {
        $q->where('a.kategori', $r->kategori);
    }

    if ($r->filled('cari')) {
        $cari = $r->cari;

        $q->where(function ($w) use ($cari) {
            $w->where('a.nomor_pesanan', 'like', "%{$cari}%")
              ->orWhere('a.nama_pelanggan', 'like', "%{$cari}%");
        });
    }

    $data = $q
    ->orderByRaw("FIELD(a.kategori, 'Prioritas', 'Reguler')")
    ->orderBy('a.tanggal_pengiriman', 'asc')
    ->orderBy('a.id_pesanan', 'asc')
    ->get();

    return view('ppic.antrean', [
        'data' => $data,
        'kategori' => $r->kategori,
        'cari' => $r->cari
    ]);
}

}