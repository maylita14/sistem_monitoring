@extends('layout')
@section('isi')
<h1>Antrean Pesanan PPIC</h1>
<p>Daftar pesanan berdasarkan prioritas dan tanggal pengiriman.</p>
<div class="kartu">
    <h2>Filter dan Pencarian</h2>
    <form method="GET" action="{{ route('ppic.antrean') }}"
        style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <select name="kategori" style="min-width:180px;">
            <option value="">Semua Kategori</option>
            <option value="Prioritas"
                @selected($kategori == 'Prioritas')>
                Prioritas
            </option>

            <option value="Reguler"
                @selected($kategori == 'Reguler')>
                Reguler
            </option>
        </select>

        <input
            type="text"
            name="cari"
            placeholder="Cari nomor pesanan atau customer..."
            value="{{ $cari }}"
            style="min-width:260px;"
        >
        <button type="submit" class="btn">
            Cari
        </button>

        <a href="{{ route('ppic.antrean') }}" class="btn"
            style="background:#64748b;">
            Reset
        </a>
    </form>
</div>

<div class="kartu">
    <h2>Daftar Antrean Pesanan</h2>
    <table style="width:100%; border-collapse:collapse; min-width:900px;">
        <thead>
            <tr style="background:#e9ecef;">
                <th style="padding:12px;">No</th>
                <th style="padding:12px;">Nomor Pesanan</th>
                <th style="padding:12px;">Customer</th>
                <th style="padding:12px;">Produk</th>
                <th style="padding:12px;">Jumlah</th>
                <th style="padding:12px;">Kategori</th>
                <th style="padding:12px;">Tanggal Pengiriman</th>
                <th style="padding:12px;">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($data as $i => $p)

                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:12px;">{{ $i + 1 }}</td>

                    <td style="padding:12px;">
                        {{ $p->nomor_pesanan }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->nama_pelanggan }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->nama_produk ?? '-' }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->jumlah ?? '-' }}
                    </td>

                    <td style="padding:12px;">
                        <span class="tag {{ $p->kategori }}">
                            {{ $p->kategori }}
                        </span>
                    </td>

                    <td style="padding:12px;">
                        {{ $p->tanggal_pengiriman }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->status }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8" style="padding:20px;text-align:center;">
                        Tidak ada pesanan yang sesuai dengan pencarian.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <p style="margin-top:15px;">
        Total data ditemukan: <b>{{ $data->count() }}</b>
    </p>
</div>

@endsection