<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class ProduksiController extends Controller
{
    public function dashboard()
    {
        $total = DB::table('pekerjaan_produksi')->count();

        $menunggu = DB::table('pekerjaan_produksi')
            ->where('status', 'Menunggu')->count();

        $berjalan = DB::table('pekerjaan_produksi')
            ->where('status', 'Berjalan')->count();

        $ditunda = DB::table('pekerjaan_produksi')
            ->where('status', 'Ditunda')->count();

        $selesai = DB::table('pekerjaan_produksi')
            ->where('status', 'Selesai')->count();

        $pekerjaan = DB::table('pekerjaan_produksi as pp')
            ->join('detail_pesanan as dp', 'pp.id_detail_pesanan', '=', 'dp.id_detail_pesanan')
            ->join('pesanan as p', 'dp.id_pesanan', '=', 'p.id_pesanan')
            ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
            ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')
            ->whereNotNull('p.spk_diserahkan_pada')
            ->select(
                'pp.id_pekerjaan',
                'pp.status',
                'pp.progres',
                'p.nomor_pesanan',
                'p.nomor_spk',
                'c.nama as nama_pelanggan',
                'pr.nama as nama_produk',
                'dp.jumlah'
            )
            ->orderBy('pp.id_pekerjaan')
            ->get();

        return view('produksi.dashboard', compact(
            'total',
            'menunggu',
            'berjalan',
            'ditunda',
            'selesai',
            'pekerjaan'
        ));
    }
}