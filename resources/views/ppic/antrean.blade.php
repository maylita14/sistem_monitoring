@extends('layout')
@section('isi')

<h1>Antrean Pesanan PPIC</h1>
<p>Daftar pesanan berdasarkan prioritas dan tanggal pengiriman.</p>

@if(session('sukses'))
    <div class="kartu" style="background:#dcfce7; color:#166534;">
        {{ session('sukses') }}
    </div>
@endif

@if($errors->any())
    <div class="kartu" style="background:#fee2e2; color:#991b1b;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="kartu">
    <h2>Filter dan Pencarian</h2>
    <form method="GET"
        action="{{ route('ppic.antrean') }}"
        id="formFilter"
        style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <select name="kategori" id="kategori" style="min-width:180px;">
            <option value="">Semua Kategori</option>
            <option value="Prioritas" @selected($kategori == 'Prioritas')>Prioritas</option>
            <option value="Reguler" @selected($kategori == 'Reguler')>Reguler</option>
        </select>

        <input type="text"
            name="cari"
            id="cari"
            placeholder="Cari nomor pesanan atau customer..."
            value="{{ $cari }}"
            style="min-width:260px;"
            autocomplete="off">
        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('ppic.antrean') }}"
            class="btn"
            style="background:#64748b;">
            Reset
        </a>
    </form>
</div>

<div class="kartu">
    <h2>Daftar Antrean Pesanan</h2>
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:1100px;">
            <thead>
                <tr style="background:#e9ecef;">
                    <th style="padding:12px;">No</th>
                    <th style="padding:12px;">Nomor Pesanan</th>
                    <th style="padding:12px;">Customer</th>
                    <th style="padding:12px;">Produk</th>
                    <th style="padding:12px;">Jumlah</th>
                    <th style="padding:12px;">Kategori</th>
                    <th style="padding:12px;">Tanggal Pengiriman</th>
                    <th style="padding:12px;">Status Pesanan</th>
                    <th style="padding:12px;">Penyerahan SPK</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $idSebelumnya = null;
                @endphp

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

                        <td style="padding:12px; min-width:220px;">
                            @if($idSebelumnya != $p->id_pesanan)
                                @if($p->spk_diserahkan_pada)
                                    <span style="color:#15803d; font-weight:bold;">
                                        SPK Sudah Keluar
                                    </span>

                                    <p style="margin:5px 0;">
                                        Nomor: {{ $p->nomor_spk }}
                                    </p>

                                    <small>
                                        {{ \Carbon\Carbon::parse($p->spk_diserahkan_pada)->format('d-m-Y H:i') }}
                                    </small>

                                    @if($p->keterangan_spk)
                                        <p style="margin-top:5px;">
                                            {{ $p->keterangan_spk }}
                                        </p>
                                    @endif

                                @else
                                    <span style="color:#b45309; font-weight:bold;">
                                        BARU - Belum Diserahkan
                                    </span>

                                    <details style="margin-top:10px;">
                                        <summary class="btn" style="cursor:pointer;">
                                            Serahkan SPK
                                        </summary>

                                        <form method="POST"
                                            action="{{ route('ppic.serahkan-spk', $p->id_pesanan) }}"
                                            style="margin-top:12px;">
                                            @csrf
                                            @method('PUT')
                                            <label>Nomor SPK</label>
                                            <input type="text"
                                                name="nomor_spk"
                                                required
                                                maxlength="50"
                                                placeholder="Masukkan nomor SPK"
                                                style="width:100%; margin:5px 0 10px;">
                                            <label>Keterangan</label>
                                            <textarea name="keterangan_spk"
                                                rows="3"
                                                placeholder="Keterangan penyerahan SPK"
                                                style="width:100%; margin:5px 0 10px;"></textarea>
                                            <button type="submit" class="btn">
                                                Konfirmasi Penyerahan
                                            </button>
                                        </form>
                                    </details>
                                @endif

                                @php
                                    $idSebelumnya = $p->id_pesanan;
                                @endphp
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding:20px;text-align:center;">
                            Tidak ada pesanan yang sesuai dengan pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p style="margin-top:15px;">
        Total data ditemukan: <b>{{ $data->count() }}</b>
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formFilter');
    const cari = document.getElementById('cari');
    const kategori = document.getElementById('kategori');
    let waktuTunggu;
    cari.addEventListener('input', function () {
        clearTimeout(waktuTunggu);
        waktuTunggu = setTimeout(function () {
            form.requestSubmit();
        }, 400);
    });
    kategori.addEventListener('change', function () {
        form.requestSubmit();
    });
});
</script>

@endsection