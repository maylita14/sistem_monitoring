<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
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
        
$hari = Carbon::now();

$tandai = DB::table('pesanan')
    ->whereNotNull('spk_diserahkan_pada')
    ->whereNotNull('tanggal_pengiriman')
    ->pluck('tanggal_pengiriman')
    ->map(function ($tanggal) {
        return Carbon::parse($tanggal)->toDateString();
    })
    ->toArray();

$kirim = DB::table('pesanan as p')
    ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
    ->whereNotNull('p.spk_diserahkan_pada')
    ->whereDate('p.tanggal_pengiriman', '>=', Carbon::today())
    ->orderBy('p.tanggal_pengiriman')
    ->limit(5)
    ->select(
        'p.nomor_pesanan',
        'p.tanggal_pengiriman',
        'c.nama'
    )
    ->get();

        return view('produksi.dashboard', compact(
    'total',
    'menunggu',
    'berjalan',
    'ditunda',
    'selesai',
    'pekerjaan',
    'hari',
    'tandai',
    'kirim'
));
    }


public function pekerjaan()
{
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

    return view('produksi.pekerjaan', compact('pekerjaan'));
}

public function update(Request $request, $id)
{
    $data = $request->validate([
        'status' => 'required|in:Menunggu,Berjalan,Ditunda,Selesai',
        'keterangan' => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($data, $id) {

        $pekerjaan = DB::table('pekerjaan_produksi')
            ->where('id_pekerjaan', $id)
            ->lockForUpdate()
            ->first();

        abort_if(!$pekerjaan, 404);

        DB::table('pekerjaan_produksi')
            ->where('id_pekerjaan', $id)
            ->update([
                'status' => $data['status'],
                'waktu_mulai' => $data['status'] === 'Berjalan'
                    ? ($pekerjaan->waktu_mulai ?? now())
                    : $pekerjaan->waktu_mulai,
                'waktu_selesai' => $data['status'] === 'Selesai'
                    ? now()
                    : null,
            ]);

        if ($pekerjaan->status !== $data['status']) {
            DB::table('riwayat_status')->insert([
                'id_pekerjaan' => $id,
                'status_lama' => $pekerjaan->status,
                'status_baru' => $data['status'],
                'alasan' => $data['keterangan'] ?? null,
                'diubah_oleh' => auth()->id(),
                'diubah_pada' => now(),
            ]);
        }
    });

    return redirect()
        ->route('produksi.dashboard')
        ->with('sukses', 'Status pekerjaan berhasil diperbarui.');
}


public function riwayat()
{
    $riwayat = DB::table('riwayat_status as rs')
        ->join('pekerjaan_produksi as pp', 'rs.id_pekerjaan', '=', 'pp.id_pekerjaan')
        ->join('detail_pesanan as dp', 'pp.id_detail_pesanan', '=', 'dp.id_detail_pesanan')
        ->join('pesanan as p', 'dp.id_pesanan', '=', 'p.id_pesanan')
        ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
        ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')
        ->join('pengguna as u', 'rs.diubah_oleh', '=', 'u.id_pengguna')
        ->select(
            'rs.status_lama',
            'rs.status_baru',
            'rs.alasan',
            'rs.diubah_pada',
            'u.nama as nama_pengguna',
            'p.nomor_pesanan',
            'p.nomor_spk',
            'c.nama as nama_pelanggan',
            'pr.nama as nama_produk',
            'dp.jumlah'
        )
        ->orderBy('rs.diubah_pada', 'desc')
        ->get();

    return view('produksi.riwayat', compact('riwayat'));
}

}