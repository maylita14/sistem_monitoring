@extends('layout')
@section('isi')
<h1>Monitoring Pesanan</h1>
<form><select name="status" onchange="this.form.submit()"><option value="">Semua status</option>
    @foreach(['Menunggu','Dijadwalkan','Diproses','Selesai','Dibatalkan'] as $s)<option @selected(request('status')==$s)>{{ $s }}</option>@endforeach
</select></form>
<div class="kartu">
    @forelse($data as $p)
        <div class="baris"><div>{{ $p->nomor_pesanan }}<br><b>{{ $p->nama }}</b>, {{ $p->ringkas }}</div><div>Target {{ $p->tanggal_pengiriman }} <span class="tag kuning">{{ $p->status }}</span></div></div>
    @empty
        <p>Tidak ada pesanan.</p>
    @endforelse
</div>
@endsection