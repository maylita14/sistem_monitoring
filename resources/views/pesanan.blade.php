@extends('layout')
@section('isi')
<h1>Data Pesanan</h1>
<form>
    <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nomor atau customer">
    <select name="kategori"><option value="">Semua kategori</option>@foreach(['Prioritas','Reguler'] as $k)<option @selected(request('kategori')==$k)>{{ $k }}</option>@endforeach</select>
    <button class="btn">Cari</button>
</form>
<div class="kartu">
    @forelse($data as $p)
        <div class="baris">
            <div>{{ $p->nomor_pesanan }} <span class="tag {{ $p->kategori }}">{{ $p->kategori }}</span><br><b>{{ $p->nama }}</b>, {{ $p->ringkas }}<br>Kirim {{ $p->tanggal_pengiriman }}</div>
            <div><span class="tag">{{ $p->status }}</span>
                @if($p->status=='Menunggu')
                    <a class="btn" href="{{ route('pesanan.ubah',$p->id_pesanan) }}">Ubah</a>
                    <form method="post" action="{{ route('pesanan.batal',$p->id_pesanan) }}" style="display:inline">@csrf @method('put')<button class="btn">Batalkan</button></form>
                @endif
            </div>
        </div>
    @empty
        <p>Pesanan tidak ditemukan.</p>
    @endforelse
</div>
@endsection