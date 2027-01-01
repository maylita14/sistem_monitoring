<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarketingController extends Controller
{
    private function daftar()
    {
        return DB::table('pesanan as p')
    ->join('pelanggan as c', 'c.id_pelanggan', '=', 'p.id_pelanggan')
    ->select('p.*', 'c.nama', 'p.kategori')
    ->selectRaw("(select group_concat(concat(d.jumlah,'x ',pr.nama) separator ', ')
        from detail_pesanan d
        join produk pr on pr.id_produk = d.id_produk
        where d.id_pesanan = p.id_pesanan) as ringkas")
    ->selectRaw("
        CASE
            WHEN p.status = 'Dibatalkan' THEN 'Dibatalkan'
            WHEN EXISTS (
                SELECT 1
                FROM pekerjaan_produksi pp
                JOIN detail_pesanan dp
                    ON dp.id_detail_pesanan = pp.id_detail_pesanan
                WHERE dp.id_pesanan = p.id_pesanan
            )
            AND NOT EXISTS (
                SELECT 1
                FROM pekerjaan_produksi pp
                JOIN detail_pesanan dp
                    ON dp.id_detail_pesanan = pp.id_detail_pesanan
                WHERE dp.id_pesanan = p.id_pesanan
                AND pp.status != 'Selesai'
            ) THEN 'Selesai'
            WHEN EXISTS (
                SELECT 1
                FROM pekerjaan_produksi pp
                JOIN detail_pesanan dp
                    ON dp.id_detail_pesanan = pp.id_detail_pesanan
                WHERE dp.id_pesanan = p.id_pesanan
                AND pp.status = 'Berjalan'
            ) THEN 'Berjalan'
            WHEN EXISTS (
                SELECT 1
                FROM pekerjaan_produksi pp
                JOIN detail_pesanan dp
                    ON dp.id_detail_pesanan = pp.id_detail_pesanan
                WHERE dp.id_pesanan = p.id_pesanan
                AND pp.status = 'Ditunda'
            ) THEN 'Ditunda'
            WHEN EXISTS (
                SELECT 1
                FROM pekerjaan_produksi pp
                JOIN detail_pesanan dp
                    ON dp.id_detail_pesanan = pp.id_detail_pesanan
                WHERE dp.id_pesanan = p.id_pesanan
            ) THEN 'Menunggu'
            WHEN p.spk_diserahkan_pada IS NOT NULL THEN 'Diserahkan SPK'
            ELSE p.status
        END AS status_monitoring
    ");
    }

    public function dashboard()
    {
        $hari = now('Asia/Jakarta');
        $aktif = fn () => $this->daftar()->whereNotIn('p.status', ['Selesai', 'Dibatalkan']);
        return view('dashboard', [
            'hari' => $hari,
            'angka' => [
                'Total pesanan' => DB::table('pesanan')->count(),
                'Diproses' => DB::table('pesanan')->where('status', 'Diproses')->count(),
                'Menunggu jadwal' => DB::table('pesanan')->where('status', 'Menunggu')->count(),
                'Prioritas aktif' => $aktif()->where('p.kategori', 'Prioritas')->count(),
            ],
            'terbaru' => $this->daftar()->orderByDesc('p.dibuat_pada')->limit(5)->get(),
            'porsi' => DB::table('pesanan')->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'kirim' => $aktif()->where('p.tanggal_pengiriman', '>=', $hari->toDateString())
                ->orderBy('p.tanggal_pengiriman')->limit(4)->get(),
            'tandai' => $aktif()->pluck('p.tanggal_pengiriman')->all(),
        ]);
    }

    public function pelanggan()
    {
        return view('pelanggan', [
            'data' => DB::table('pelanggan')->orderBy('nama')->get(),
            'edit' => null,
        ]);
    }

    public function simpanPelanggan(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        DB::table('pelanggan')->insert($data + [
            'dibuat_oleh' => $r->user()->id_pengguna
        ]);

        return redirect()->route('pelanggan')
            ->with('ok', 'Customer berhasil ditambahkan.');
    }

    public function editPelanggan(int $id)
    {
        $customer = DB::table('pelanggan')
            ->where('id_pelanggan', $id)
            ->first();
        abort_unless($customer, 404);

        return view('pelanggan', [
            'data' => DB::table('pelanggan')->orderBy('nama')->get(),
            'edit' => $customer,
        ]);
    }

    public function updatePelanggan(Request $r, int $id)
    {
        $customer = DB::table('pelanggan')
            ->where('id_pelanggan', $id)
            ->first();
        abort_unless($customer, 404);

        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        DB::table('pelanggan')
            ->where('id_pelanggan', $id)
            ->update($data);

        return redirect()->route('pelanggan')
            ->with('ok', 'Data customer berhasil diperbarui.');
    }
    
    public function pesanan(Request $r)
    {
        $q = $this->daftar()
        ->reorder()
        ->orderByRaw("FIELD(p.kategori, 'Prioritas', 'Reguler')")
        ->orderBy('p.tanggal_pengiriman', 'asc')
        ->orderBy('p.dibuat_pada', 'asc')
        ->orderBy('p.id_pesanan', 'asc');

        if ($r->filled('kategori')) {
        $q->where('p.kategori', $r->kategori);
    }

        if ($r->filled('cari')) {
            $q->where(function ($w) use ($r) {
                $w->where('p.nomor_pesanan', 'like', "%{$r->cari}%")
              ->orWhere('c.nama', 'like', "%{$r->cari}%");
        });
    }

        return view('pesanan', ['data' => $q->get()]);
    }

    
public function monitoring(Request $r)
{
    $q = DB::table('pesanan as p')
        ->join('pelanggan as c', 'c.id_pelanggan', '=', 'p.id_pelanggan')
        ->leftJoin('detail_pesanan as dp', 'dp.id_pesanan', '=', 'p.id_pesanan')
        ->leftJoin('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
        ->leftJoin('pekerjaan_produksi as pp', 'pp.id_detail_pesanan', '=', 'dp.id_detail_pesanan')
        ->select(
            'p.id_pesanan',
            'p.nomor_pesanan',
            'p.nomor_spk',
            'p.kategori',
            'p.tanggal_pengiriman',
            'p.spk_diserahkan_pada',
            'p.status as status_pesanan',
            'c.nama',
            'pr.nama as nama_produk',
            'dp.jumlah',
            'pp.status as status_produksi'
        );

    $q->selectRaw("
        CASE
            WHEN p.status = 'Dibatalkan' THEN 'Dibatalkan'
            WHEN pp.status IS NOT NULL THEN pp.status
            WHEN p.spk_diserahkan_pada IS NOT NULL THEN 'Diserahkan SPK'
            ELSE 'Menunggu'
        END as status_monitoring
    ");

    if ($r->filled('status')) {
        $q->whereRaw("
            CASE
                WHEN p.status = 'Dibatalkan' THEN 'Dibatalkan'
                WHEN pp.status IS NOT NULL THEN pp.status
                WHEN p.spk_diserahkan_pada IS NOT NULL THEN 'Diserahkan SPK'
                ELSE 'Menunggu'
            END = ?
        ", [$r->status]);
    }

    $data = $q
        ->orderByRaw("FIELD(p.kategori, 'Prioritas', 'Reguler')")
        ->orderBy('p.tanggal_pengiriman')
        ->orderBy('p.id_pesanan')
        ->orderBy('dp.id_detail_pesanan')
        ->get();

    return view('monitoring', compact('data'));
}

    private function bisaDiubah(int $id)
    {
        $p = DB::table('pesanan')->where('id_pesanan', $id)->lockForUpdate()->first();
        abort_unless($p, 404);
        abort_if(
    $p->spk_diserahkan_pada !== null,
    403,
    'Pesanan sudah diserahkan SPK dan tidak dapat diubah atau dibatalkan.'
);
        $terjadwal = DB::table('detail_jadwal as j')
            ->join('detail_pesanan as d', 'd.id_detail_pesanan', '=', 'j.id_detail_pesanan')
            ->where('d.id_pesanan', $id)->exists();
        abort_if($p->status !== 'Menunggu' || $terjadwal, 403, 'Pesanan sudah masuk jadwal, tidak bisa diubah.');
        return $p;
    }

    public function form(?int $id = null)
    {
        return view('form', [
            'p' => $id ? $this->bisaDiubah($id) : null,
            'item' => $id ? DB::table('detail_pesanan')->where('id_pesanan', $id)->get() : collect(),
            'pelanggan' => DB::table('pelanggan')->orderBy('nama')->get(),
            'produk' => DB::table('produk')->orderBy('nama')->get(),
        ]);
    }

    public function simpan(Request $r, ?int $id = null)
    {
        $data = $r->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'tanggal_pesanan' => 'required|date',
            'tanggal_pengiriman' => 'required|date|after_or_equal:tanggal_pesanan',
            'kategori' => 'required|in:Prioritas,Reguler',
            'item' => 'required|array',
            'item.*.id_produk' => 'nullable|exists:produk,id_produk',
            'item.*.jumlah' => 'nullable|required_with:item.*.id_produk|integer|min:1',
        ]);
        $item = collect($data['item'])->filter(fn ($i) => ! empty($i['id_produk']));
        if ($item->isEmpty()) return back()->withErrors('Isi minimal satu produk.')->withInput();
        unset($data['item']);

        DB::transaction(function () use ($r, $id, $data, $item) {
            if ($id) {
                $this->bisaDiubah($id);
                DB::table('pesanan')->where('id_pesanan', $id)->update($data);
                DB::table('detail_pesanan')->where('id_pesanan', $id)->delete();
            } else {
                $id = DB::table('pesanan')->insertGetId($data + [
                    'nomor_pesanan' => 'PO-'.now('Asia/Jakarta')->format('ymdHisv'),
                    'dibuat_oleh' => $r->user()->id_pengguna,
                ]);
            }
            foreach ($item as $i) DB::table('detail_pesanan')->insert(['id_pesanan' => $id] + $i);
        });
        return redirect()->route('pesanan')->with('ok', 'Pesanan disimpan.');
    }

    public function batal(int $id)
    {
        DB::transaction(function () use ($id) {
            $this->bisaDiubah($id);
            DB::table('pesanan')->where('id_pesanan', $id)->update(['status' => 'Dibatalkan']);
        });
        return back()->with('ok', 'Pesanan dibatalkan.');
    }
}