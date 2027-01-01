@extends('layout')
@section('isi')

<h1>Dashboard Kepala Regu Assembling</h1>
<p>Monitoring pekerjaan produksi berdasarkan SPK dari PPIC.</p>
{{-- RINGKASAN PEKERJAAN --}}
{{-- FILTER KATEGORI --}}
<div class="kartu">
    <h2>Filter Kategori Pesanan</h2>

    <form method="GET"
        action="{{ route('produksi.dashboard') }}"
        style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">

        <select name="kategori"
            onchange="this.form.submit()"
            style="min-width:200px;">

            <option value="">Semua Kategori</option>

            <option value="Prioritas"
                {{ ($kategori ?? '') == 'Prioritas' ? 'selected' : '' }}>
                Prioritas
            </option>

            <option value="Reguler"
                {{ ($kategori ?? '') == 'Reguler' ? 'selected' : '' }}>
                Reguler
            </option>
        </select>

        <a href="{{ route('produksi.dashboard') }}"
            class="btn"
            style="background:#64748b;">
            Reset Filter
        </a>
    </form>
</div>

{{-- RINGKASAN PEKERJAAN --}}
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

{{-- KONTEN UTAMA --}}
<div class="dua">

    {{-- KOLOM KIRI --}}
    <div>

        {{-- PEKERJAAN MENUNGGU --}}
        <div class="kartu">
            <h2>Pesanan Baru / Menunggu</h2>

            @forelse($pekerjaan->where('status', 'Menunggu') as $p)
                <div class="baris">
                    <div>
                        <b>{{ $p->nomor_pesanan }}</b>
                        <br>
                        {{ $p->nama_pelanggan }}
<br>
<small>
    <b class="{{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </b>
    |
    Kirim: {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d-m-Y') }}
</small>
<br>
<small>{{ $p->nama_produk }} ({{ $p->jumlah }})</small>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    <span class="tag {{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </span>

    <span class="tag">Menunggu</span>
</div>
                </div>
            @empty
                <p>Tidak ada pekerjaan yang menunggu.</p>
            @endforelse
        </div>

        {{-- PEKERJAAN BERJALAN DAN DITUNDA --}}
        <div class="status-dua">

            <div class="kartu">
                <h2>Sedang Dikerjakan</h2>

                @forelse($pekerjaan->where('status', 'Berjalan') as $p)
                    <div class="baris">
                        <div>
                            <b>{{ $p->nomor_pesanan }}</b>
                            <br>
                            {{ $p->nama_pelanggan }}
<br>
<small>
    <b class="{{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </b>
    |
    Kirim: {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d-m-Y') }}
</small>
<br>
<small>{{ $p->nama_produk }} ({{ $p->jumlah }})</small>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    <span class="tag {{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </span>
    <span class="tag">Berjalan</span>
</div>
                    </div>
                @empty
                    <p>Belum ada pekerjaan berjalan.</p>
                @endforelse
            </div>

            <div class="kartu">
                <h2>Ditunda</h2>

                @forelse($pekerjaan->where('status', 'Ditunda') as $p)
                    <div class="baris">
                        <div>
                            <b>{{ $p->nomor_pesanan }}</b>
                            <br>
                            {{ $p->nama_pelanggan }}
<br>
<small>
    <b class="{{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </b>
    |
    Kirim: {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d-m-Y') }}
</small>
<br>
<small>{{ $p->nama_produk }} ({{ $p->jumlah }})</small>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    <span class="tag {{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </span>
    <span class="tag kuning">Ditunda</span>
</div>
                    </div>
                @empty
                    <p>Tidak ada pekerjaan ditunda.</p>
                @endforelse
            </div>

        </div>

        {{-- PEKERJAAN SELESAI --}}
        <div class="kartu">
            <h2>Pekerjaan Selesai</h2>

            @forelse($pekerjaan->where('status', 'Selesai') as $p)
                <div class="baris">
                    <div>
                        <b>{{ $p->nomor_pesanan }}</b>
                        <br>
                        {{ $p->nama_pelanggan }}
<br>
<small>
    <b class="{{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </b>
    |
    Kirim: {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d-m-Y') }}
</small>
<br>
<small>{{ $p->nama_produk }} ({{ $p->jumlah }})</small>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    <span class="tag {{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
        {{ $p->kategori }}
    </span>
    <span class="tag">Selesai</span>
</div>
                </div>
            @empty
                <p>Belum ada pekerjaan yang selesai.</p>
            @endforelse
        </div>

        <a href="{{ route('produksi.pekerjaan') }}" class="btn">
            Lihat Semua Pekerjaan
        </a>

    </div>

    {{-- KOLOM KANAN: KALENDER DAN PENGIRIMAN --}}
    <div>

        {{-- KALENDER --}}
        <div class="kartu">
            <h2>
                Kalender Pengiriman
                <br>
                <small>{{ $hari->locale('id')->translatedFormat('F Y') }}</small>
            </h2>

            <div class="kal">
                @foreach(['SN','SL','RB','KM','JM','SB','MG'] as $h)
                    <b>{{ $h }}</b>
                @endforeach

                @for($i = 1; $i < $hari->copy()->startOfMonth()->dayOfWeekIso; $i++)
                    <span></span>
                @endfor

                @for($d = 1; $d <= $hari->daysInMonth; $d++)
                    @php
                        $tanggal = $hari->copy()->day($d)->toDateString();
                    @endphp

                    <span class="{{ $d == $hari->day ? 'kini' : (in_array($tanggal, $tandai) ? 'kirim' : '') }}">
                        {{ $d }}
                    </span>
                @endfor
            </div>

            <p style="margin-top:15px;font-size:12px;">
                <span style="display:inline-block;background:#f5c400;width:10px;height:10px;border-radius:50%;"></span>
                Tanggal pengiriman
            </p>
        </div>

        {{-- PENGIRIMAN TERDEKAT --}}
        <div class="kartu">
            <h2>Pengiriman Terdekat</h2>

            @forelse($kirim as $p)
                <div class="baris">
                    <div>
                        <b>{{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d/m/Y') }}</b>
                        <br>
                        {{ $p->nama }}
                        <br>
                        <small>{{ $p->nomor_pesanan }}</small>
                    </div>
                </div>
            @empty
                <p>Belum ada pengiriman terdekat.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection