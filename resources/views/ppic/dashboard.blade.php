@extends('layout')
@section('isi')

<h1>Dashboard PPIC</h1>
<p>Selamat datang di Sistem Monitoring Penjadwalan Produksi PT URAMI.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px;">

    <div class="kartu">
        <h3>Total Pesanan</h3>
        <h1>{{ $total }}</h1>
    </div>

    <div class="kartu">
        <h3>Prioritas Aktif</h3>
        <h1>{{ $prioritas }}</h1>
    </div>

    <div class="kartu">
        <h3>Reguler Aktif</h3>
        <h1>{{ $reguler }}</h1>
    </div>

    <div class="kartu">
        <h3>Antrean Aktif</h3>
        <h1>{{ $antrean }}</h1>
    </div>
</div>

<div class="kartu" style="margin-top:20px;">
    <h2>Informasi PPIC</h2>
    <p>
        Halaman ini digunakan untuk memantau antrean pesanan dari Marketing.
        Pesanan Prioritas ditempatkan terlebih dahulu, kemudian pesanan Reguler,
        dengan mempertimbangkan tanggal pengiriman.
    </p>

    <a href="{{ route('ppic.antrean') }}" class="btn">
        Lihat Antrean Pesanan
    </a>
</div>

@endsection