<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengguna')->updateOrInsert(['nama_pengguna' => 'marketing'], [
            'nama' => 'Staf Marketing', 'kata_sandi' => Hash::make('marketing123'), 'peran' => 'marketing',
        ]);
        $produk = ['PRD-01' => 'Kursi Lipat', 'PRD-02' => 'Kursi Susun', 'PRD-03' => 'Meja & Kursi Sekolah',
                   'PRD-04' => 'Meja Lipat', 'PRD-05' => 'Ranjang Tingkat'];
        foreach ($produk as $kode => $nama) {
            DB::table('produk')->updateOrInsert(['kode' => $kode], ['nama' => $nama]);
        }
    }
}