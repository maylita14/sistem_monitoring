@extends('layout')
@section('isi')
<h1>{{ $p ? 'Ubah Pesanan' : 'Input Pesanan Customer' }}</h1>
<form class="kartu" method="post" action="{{ $p ? route('pesanan.perbarui',$p->id_pesanan) : route('pesanan.simpan') }}">
    @csrf @if($p) @method('put') @endif
    <p><label>Customer <select name="id_pelanggan" required>
        @foreach($pelanggan as $c)<option value="{{ $c->id_pelanggan }}" @selected(old('id_pelanggan',$p?->id_pelanggan)==$c->id_pelanggan)>{{ $c->nama }} ({{ $c->kategori }})</option>@endforeach
    </select></label></p>
    <label>Tanggal pesanan <input type="date" name="tanggal_pesanan" value="{{ old('tanggal_pesanan',$p?->tanggal_pesanan) }}" required></label>
    <label>Tanggal pengiriman <input type="date" name="tanggal_pengiriman" value="{{ old('tanggal_pengiriman',$p?->tanggal_pengiriman) }}" required></label>
    <h2>Produk</h2>
    @for($i=0;$i<max(3,$item->count());$i++)
        <div>
            <select name="item[{{ $i }}][id_produk]"><option value="">Pilih produk</option>
                @foreach($produk as $x)<option value="{{ $x->id_produk }}" @selected(old("item.$i.id_produk",$item[$i]->id_produk ?? '')==$x->id_produk)>{{ $x->nama }}</option>@endforeach
            </select>
            <input type="number" min="1" name="item[{{ $i }}][jumlah]" placeholder="Jumlah" value="{{ old("item.$i.jumlah",$item[$i]->jumlah ?? '') }}">
        </div>
    @endfor
    <button class="btn">Simpan Pesanan</button>
</form>
@endsection