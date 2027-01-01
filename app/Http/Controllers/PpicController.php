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

    // Jumlah pesanan aktif yang belum diserahkan SPK
    $pesananBaru = DB::table('pesanan')
        ->whereNull('spk_diserahkan_pada')
        ->whereNotIn('status', ['Selesai', 'Dibatalkan'])
        ->count();

    // Query dasar untuk daftar pesanan
    $dasar = DB::table('v_antrean as a')
        ->join('pesanan as o', 'o.id_pesanan', '=', 'a.id_pesanan')
        ->select(
            'a.id_pesanan',
            'a.nomor_pesanan',
            'a.nama_pelanggan',
            'a.kategori',
            'a.tanggal_pengiriman',
            'a.status',
            'o.nomor_spk',
            'o.spk_diserahkan_pada',
            'o.keterangan_spk',
            DB::raw("(
                SELECT GROUP_CONCAT(
                    CONCAT(pr.nama, ' (', d.jumlah, ')')
                    SEPARATOR ', '
                )
                FROM detail_pesanan d
                JOIN produk pr ON pr.id_produk = d.id_produk
                WHERE d.id_pesanan = o.id_pesanan
            ) as daftar_produk")
        );

    // Daftar pesanan baru, belum diserahkan SPK
    $daftarPesananBaru = (clone $dasar)
        ->whereNull('o.spk_diserahkan_pada')
        ->orderByRaw("FIELD(a.kategori, 'Prioritas', 'Reguler')")
        ->orderBy('a.tanggal_pengiriman', 'asc')
        ->orderBy('a.id_pesanan', 'asc')
        ->get();

    // Daftar pesanan yang SPK-nya sudah diserahkan
    $pesananSpk = (clone $dasar)
        ->whereNotNull('o.spk_diserahkan_pada')
        ->orderBy('o.spk_diserahkan_pada', 'desc')
        ->get();

    // Data kalender
    $hari = \Carbon\Carbon::now();
    $tandai = DB::table('pesanan')
        ->whereNotIn('status', ['Selesai', 'Dibatalkan'])
        ->whereMonth('tanggal_pengiriman', $hari->month)
        ->whereYear('tanggal_pengiriman', $hari->year)
        ->pluck('tanggal_pengiriman')
        ->map(function ($tanggal) {
            return \Carbon\Carbon::parse($tanggal)->toDateString();
        })
        ->toArray();

    // Daftar pengiriman terdekat
    $kirim = DB::table('pesanan as o')
        ->join('pelanggan as c', 'c.id_pelanggan', '=', 'o.id_pelanggan')
        ->select('o.tanggal_pengiriman', 'c.nama')
        ->whereNotIn('o.status', ['Selesai', 'Dibatalkan'])
        ->whereDate('o.tanggal_pengiriman', '>=', $hari->toDateString())
        ->orderBy('o.tanggal_pengiriman', 'asc')
        ->limit(5)
        ->get();

    return view('ppic.dashboard', compact(
        'total',
        'prioritas',
        'reguler',
        'antrean',
        'pesananBaru',
        'daftarPesananBaru',
        'pesananSpk',
        'hari',
        'tandai',
        'kirim'
    ));
}

public function antrean(Request $r)
{
        $q = DB::table('v_antrean as a')
        ->join('pesanan as o', 'o.id_pesanan', '=', 'a.id_pesanan')
        ->leftJoin('detail_pesanan as d', 'd.id_pesanan', '=', 'a.id_pesanan')
        ->leftJoin('produk as pr', 'pr.id_produk', '=', 'd.id_produk')
        ->select(
         'a.*',
        'pr.nama as nama_produk',
        'd.jumlah',
        'o.nomor_spk',
        'o.spk_diserahkan_pada',
        'o.keterangan_spk'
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


public function cetakSpk(Request $r, $id)
{
    $data = $r->validate([
        'nomor_spk' => 'required|string|max:50'
    ]);

    $pesanan = DB::table('pesanan as p')
        ->join('pelanggan as c', 'c.id_pelanggan', '=', 'p.id_pelanggan')
        ->where('p.id_pesanan', $id)
        ->select(
            'p.id_pesanan',
            'p.nomor_pesanan',
            'p.tanggal_pesanan',
            'p.tanggal_pengiriman',
            'c.nama as nama_pelanggan'
        )
        ->first();

    abort_unless($pesanan, 404);

    // Simpan nomor SPK agar bisa digunakan saat konfirmasi penyerahan
    DB::table('pesanan')
        ->where('id_pesanan', $id)
        ->update([
            'nomor_spk' => $data['nomor_spk']
        ]);

    $detail = DB::table('detail_pesanan as dp')
        ->join('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
        ->where('dp.id_pesanan', $id)
        ->select('pr.nama as nama_produk', 'dp.jumlah')
        ->get();

    $nomorSpk = $data['nomor_spk'];

    return view('ppic.cetak-spk', compact(
        'pesanan',
        'detail',
        'nomorSpk'
    ));
}


public function serahkanSpk(Request $r, $id)
{
    $data = $r->validate([
        'keterangan_spk' => 'nullable|string'
    ]);

    $pesanan = DB::table('pesanan')
        ->where('id_pesanan', $id)
        ->first();

    abort_unless($pesanan, 404);

    if (!$pesanan->nomor_spk) {
        return back()->withErrors(
            'Cetak SPK terlebih dahulu sebelum melakukan konfirmasi penyerahan.'
        );
    }

    DB::transaction(function () use ($id, $data) {

        // Catat waktu penyerahan SPK
        DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->update([
                'spk_diserahkan_pada' => now(),
                'keterangan_spk' => $data['keterangan_spk'] ?? null
            ]);

        // Buat pekerjaan untuk seluruh produk dalam pesanan
        $detail = DB::table('detail_pesanan')
            ->where('id_pesanan', $id)
            ->get();

        foreach ($detail as $item) {
            DB::table('pekerjaan_produksi')->insertOrIgnore([
                'id_detail_pesanan' => $item->id_detail_pesanan,
                'status' => 'Menunggu',
                'progres' => 0
            ]);
        }
    });

    return redirect()
        ->route('ppic.antrean')
        ->with('sukses', 'SPK berhasil diserahkan dan seluruh pekerjaan produksi telah diteruskan kepada Kepala Regu Assembling.');
}
}