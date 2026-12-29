
@extends('layout')

@section('isi')

<h1>Dashboard Kepala Regu Assembling</h1>
<p>Monitoring pekerjaan produksi berdasarkan SPK dari PPIC.</p>

<div class="kartu">
    <div class="angka">
        <div>
            Total Pekerjaan
            <b>{{ $total }}</b>
        </div>

        <div>
            Menunggu
            <b>{{ $menunggu }}</b>
        </div>

        <div>
            Sedang Dikerjakan
            <b>{{ $berjalan }}</b>
        </div>

        <div>
            Ditunda
            <b>{{ $ditunda }}</b>
        </div>

        <div>
            Selesai
            <b>{{ $selesai }}</b>
        </div>
    </div>
</div>

<div class="kartu">
    <h2>Daftar Pekerjaan Produksi</h2>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Pesanan</th>
                    <th>Nomor SPK</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Progres</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pekerjaan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nomor_pesanan }}</td>
                        <td>{{ $p->nomor_spk }}</td>
                        <td>{{ $p->nama_pelanggan }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->jumlah }}</td>
                        <td>{{ $p->status }}</td>
                        <td>{{ $p->progres }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada pekerjaan produksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection