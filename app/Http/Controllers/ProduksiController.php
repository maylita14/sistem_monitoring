<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
class ProduksiController extends Controller
{
    
public function dashboard(Request $request)
{
    // Ambil filter kategori
    $kategori = in_array($request->kategori, ['Prioritas', 'Reguler'])
        ? $request->kategori
        : '';

    // Query dasar pekerjaan produksi
    $dasar = DB::table('pekerjaan_produksi as pp')
        ->join('detail_pesanan as dp', 'pp.id_detail_pesanan', '=', 'dp.id_detail_pesanan')
        ->join('pesanan as p', 'dp.id_pesanan', '=', 'p.id_pesanan')
        ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
        ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')
        ->whereNotNull('p.spk_diserahkan_pada');

    // Terapkan filter kategori
    if ($kategori !== '') {
        $dasar->where('p.kategori', $kategori);
    }

    // Ringkasan pekerjaan mengikuti filter kategori
    $total = (clone $dasar)->count();

    $menunggu = (clone $dasar)
        ->where('pp.status', 'Menunggu')->count();

    $berjalan = (clone $dasar)
        ->where('pp.status', 'Berjalan')->count();

    $ditunda = (clone $dasar)
        ->where('pp.status', 'Ditunda')->count();

    $selesai = (clone $dasar)
        ->where('pp.status', 'Selesai')->count();

    // Daftar pekerjaan
    $pekerjaan = (clone $dasar)
        ->select(
            'pp.id_pekerjaan',
            'pp.status',
            'pp.progres',
            'p.nomor_pesanan',
            'p.nomor_spk',
            'p.kategori',
            'p.tanggal_pengiriman',
            'c.nama as nama_pelanggan',
            'pr.nama as nama_produk',
            'dp.jumlah'
        )
        ->orderByRaw("FIELD(p.kategori, 'Prioritas', 'Reguler')")
        ->orderBy('p.tanggal_pengiriman', 'asc')
        ->orderBy('p.id_pesanan', 'asc')
        ->get();

    // Kalender pengiriman
    $hari = Carbon::now();

    $queryTandai = DB::table('pesanan')
        ->whereNotNull('spk_diserahkan_pada')
        ->whereNotNull('tanggal_pengiriman');

    if ($kategori !== '') {
        $queryTandai->where('kategori', $kategori);
    }

    $tandai = $queryTandai->pluck('tanggal_pengiriman')
        ->map(function ($tanggal) {
            return Carbon::parse($tanggal)->toDateString();
        })
        ->toArray();

    // Pengiriman terdekat
    $queryKirim = DB::table('pesanan as p')
        ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
        ->whereNotNull('p.spk_diserahkan_pada')
        ->whereDate('p.tanggal_pengiriman', '>=', Carbon::today());

    if ($kategori !== '') {
        $queryKirim->where('p.kategori', $kategori);
    }

    $kirim = $queryKirim
        ->orderBy('p.tanggal_pengiriman', 'asc')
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
        'kirim',
        'kategori'
    ));
}

public function pekerjaan(Request $request)
{
    $q = DB::table('pekerjaan_produksi as pp')
        ->join('detail_pesanan as dp', 'dp.id_detail_pesanan', '=', 'pp.id_detail_pesanan')
        ->join('pesanan as p', 'p.id_pesanan', '=', 'dp.id_pesanan')
        ->join('pelanggan as c', 'c.id_pelanggan', '=', 'p.id_pelanggan')
        ->join('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
        ->whereNotNull('p.spk_diserahkan_pada')
        ->select(
            'pp.id_pekerjaan',
            'pp.status',
            'pp.progres',
            'p.nomor_pesanan',
            'p.nomor_spk',
            'p.kategori',
            'p.tanggal_pengiriman',
            'c.nama as nama_pelanggan',
            'pr.nama as nama_produk',
            'dp.jumlah'
        );

    // Filter kategori pesanan
    if (in_array($request->kategori, ['Prioritas', 'Reguler'])) {
        $q->where('p.kategori', $request->kategori);
    }

    // Urutan prioritas dan tanggal pengiriman
    $pekerjaan = $q
        ->orderByRaw("FIELD(p.kategori, 'Prioritas', 'Reguler')")
        ->orderBy('p.tanggal_pengiriman', 'asc')
        ->orderBy('p.id_pesanan', 'asc')
        ->get();

    return view('produksi.pekerjaan', [
        'pekerjaan' => $pekerjaan,
        'kategori' => $request->kategori
    ]);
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
    // Ambil ID riwayat terakhir untuk setiap pekerjaan
    $riwayatTerakhir = DB::table('riwayat_status')
        ->selectRaw('id_pekerjaan, MAX(id_riwayat_status) as id_terakhir')
        ->groupBy('id_pekerjaan');

    $riwayat = DB::table('pekerjaan_produksi as pp')
        ->join('detail_pesanan as dp', 'pp.id_detail_pesanan', '=', 'dp.id_detail_pesanan')
        ->join('pesanan as p', 'dp.id_pesanan', '=', 'p.id_pesanan')
        ->join('pelanggan as c', 'p.id_pelanggan', '=', 'c.id_pelanggan')
        ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')

        ->leftJoinSub($riwayatTerakhir, 'terakhir', function ($join) {
            $join->on('pp.id_pekerjaan', '=', 'terakhir.id_pekerjaan');
        })

        ->leftJoin('riwayat_status as rs', 'rs.id_riwayat_status', '=', 'terakhir.id_terakhir')
        ->leftJoin('pengguna as u', 'rs.diubah_oleh', '=', 'u.id_pengguna')

        ->select(
            'pp.id_pekerjaan',
            'pp.status as status_baru',
            'rs.status_lama',
            'rs.alasan',
            'rs.diubah_pada',
            'u.nama as nama_pengguna',
            'p.nomor_pesanan',
            'p.nomor_spk',
            'c.nama as nama_pelanggan',
            'pr.nama as nama_produk',
            'dp.jumlah'
        )

        ->whereNotNull('p.spk_diserahkan_pada')
        ->orderByDesc('rs.diubah_pada')
        ->get();

    return view('produksi.riwayat', compact('riwayat'));
}
}