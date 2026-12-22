@extends('layout')
@section('isi')
<span>{{ $hari->locale('id')->translatedFormat('l, j F Y') }}</span>
<h1>Pesanan Customer, {{ auth()->user()->nama }}</h1>
<div class="kartu"><div class="angka">@foreach($angka as $label=>$n)<div>{{ $label }}<b>{{ $n }}</b></div>@endforeach</div></div>
<div class="dua">
    <div>
        <div class="kartu">
            <h2>Daftar Pesanan Customer</h2>
            @forelse($terbaru as $p)
                <div class="baris"><div>{{ $p->nomor_pesanan }} <span class="tag {{ $p->kategori }}">{{ $p->kategori }}</span><br><b>{{ $p->nama }}</b>, {{ $p->ringkas }}</div><span class="tag">{{ $p->status }}</span></div>
            @empty
                <p>Belum ada pesanan.</p>
            @endforelse
        </div>
        <div class="kartu">
            <h2>Monitoring Status</h2>
            @foreach(['Menunggu','Dijadwalkan','Diproses','Selesai'] as $s)
                <div>{{ $s }} ({{ $porsi[$s] ?? 0 }})<progress max="{{ max(1,$porsi->sum()) }}" value="{{ $porsi[$s] ?? 0 }}"></progress></div>
            @endforeach
        </div>
    </div>
    <div>
        <div class="kartu">
            <h2>{{ $hari->locale('id')->translatedFormat('F Y') }}</h2>
            <div class="kal">
                @foreach(['SN','SL','RB','KM','JM','SB','MG'] as $h)<b>{{ $h }}</b>@endforeach
                @for($i=1;$i<$hari->copy()->startOfMonth()->dayOfWeekIso;$i++)<span></span>@endfor
                @for($d=1;$d<=$hari->daysInMonth;$d++)
                    <span class="{{ $d==$hari->day ? 'kini' : (in_array($hari->copy()->day($d)->toDateString(),$tandai) ? 'kirim' : '') }}">{{ $d }}</span>
                @endfor
            </div>
        </div>
        <div class="kartu">
            <h2>Pengiriman Terdekat</h2>
            @forelse($kirim as $p)<div class="baris"><b>{{ \Carbon\Carbon::parse($p->tanggal_pengiriman)->format('d/m') }}</b> {{ $p->nama }}</div>
            @empty<p>Belum ada jadwal kirim.</p>@endforelse
        </div>
    </div>
</div>
@endsection