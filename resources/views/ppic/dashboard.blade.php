@extends('layout')
@section('isi')

<span>{{ $hari->locale('id')->translatedFormat('l, j F Y') }}</span>
<h1>Dashboard PPIC</h1>
<p>Selamat datang di Sistem Monitoring Penjadwalan Produksi PT URAMI.</p>
{{-- Ringkasan --}}
<div class="kartu">
    <div class="angka">
        <div>Total Pesanan <b>{{ $total }}</b></div>
        <div>Pesanan Baru <b>{{ $pesananBaru }}</b></div>
        <div>Prioritas Aktif <b>{{ $prioritas }}</b></div>
        <div>Reguler Aktif <b>{{ $reguler }}</b></div>
        <div>Antrean Aktif <b>{{ $antrean }}</b></div>
    </div>
</div>

{{-- Dua kolom utama --}}
<div class="dua">
    {{-- KOLOM KIRI --}}
    <div>
        {{-- Daftar Pesanan Baru --}}
        <div class="kartu">
            <h2>Daftar Pesanan Baru</h2>
            <p>
                <b style="color:#b45309;">
                    {{ $pesananBaru }} pesanan belum diserahkan SPK.
                </b>
            </p>

            @forelse($daftarPesananBaru as $p)
                <div class="baris">
                    <div>
                        {{ $p->nomor_pesanan }}
                        <span class="tag {{ $p->kategori }}">
                            {{ $p->kategori }}
                        </span>
                        <br>
                        <b>{{ $p->nama_pelanggan }}</b>,
                        {{ $p->daftar_produk ?? '-' }}

                        <br>
                        <small>
                            Pengiriman:
                            {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d/m/Y') }}
                        </small>
                    </div>

                    <span style="color:#b45309; font-weight:bold;">
                        BARU
                    </span>
                </div>
            @empty
                <p>Belum ada pesanan baru.</p>
            @endforelse

            <a href="{{ route('ppic.antrean') }}" class="btn"
                style="margin-top:15px;">
                Lihat Semua Antrean
            </a>
        </div>

        {{-- SPK Sudah Diserahkan: langsung di bawah pesanan baru --}}
        <div class="kartu" style="margin-top:20px;">
            <h2>Daftar Pesanan SPK Sudah Diserahkan</h2>

            @forelse($pesananSpk as $p)
                <div class="baris">
                    <div>
                        <b>{{ $p->nama_pelanggan }}</b>
                        <br>
                        {{ $p->nomor_pesanan }}
                        <br>
                        <small>
                            Nomor SPK: {{ $p->nomor_spk }}
                            |
                            Diserahkan:
                            {{ \Carbon\Carbon::parse($p->spk_diserahkan_pada)->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <span style="color:#15803d; font-weight:bold;">
                        SPK Sudah Keluar
                    </span>
                </div>
            @empty
                <p>Belum ada SPK yang diserahkan kepada Kepala Regu Assembling.</p>
            @endforelse
        </div>
    </div>

    {{-- KOLOM KANAN --}}
    <div>
        {{-- Kalender --}}
        <div class="kartu">
            <h2>{{ $hari->locale('id')->translatedFormat('F Y') }}</h2>
            <div class="kal">
                @foreach(['SN','SL','RB','KM','JM','SB','MG'] as $h)
                    <b>{{ $h }}</b>
                @endforeach

                @for($i=1; $i<$hari->copy()->startOfMonth()->dayOfWeekIso; $i++)
                    <span></span>
                @endfor

                @for($d=1; $d<=$hari->daysInMonth; $d++)
                    <span class="{{ $d == $hari->day
                        ? 'kini'
                        : (in_array($hari->copy()->day($d)->toDateString(), $tandai) ? 'kirim' : '') }}">
                        {{ $d }}
                    </span>
                @endfor
            </div>

            <small>
                <span style="color:#d4a900;">●</span>
                Tanggal pengiriman
            </small>
        </div>
        {{-- Pengiriman Terdekat --}}
        <div class="kartu">
            <h2>Pengiriman Terdekat</h2>

            @forelse($kirim as $p)
                <div class="baris">
                    <b>
                        {{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d/m') }}
                    </b>
                    {{ $p->nama }}
                </div>
            @empty
                <p>Belum ada jadwal kirim.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection