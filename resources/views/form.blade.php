@extends('layout')
@section('isi')

<h1>{{ $p ? 'Ubah Pesanan' : 'Input Pesanan Customer' }}</h1>
<form class="kartu" method="post"
    action="{{ $p ? route('pesanan.perbarui', $p->id_pesanan) : route('pesanan.simpan') }}">
    @csrf
    @if($p)
        @method('put')
    @endif

    <div style="margin-bottom:18px;">
        <label>Customer</label><br>
        <select name="id_pelanggan"
            required
            style="width:280px;">
            
            @foreach($pelanggan as $c)
                <option value="{{ $c->id_pelanggan }}"
                    @selected(old('id_pelanggan', $p?->id_pelanggan) == $c->id_pelanggan)>
                    {{ $c->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div style="margin-bottom:18px;">
        <label>Kategori Pesanan</label><br>
        <select name="kategori"
            required
            style="width:280px;">
            
            <option value="Prioritas"
                @selected(old('kategori', $p?->kategori ?? '') == 'Prioritas')>
                Prioritas
            </option>

            <option value="Reguler"
                @selected(old('kategori', $p?->kategori ?? 'Reguler') == 'Reguler')>
                Reguler
            </option>
        </select>
    </div>

    <div style="margin-bottom:18px;">
        <label>Tanggal Pesanan</label><br>
        <input type="date"
            name="tanggal_pesanan"
            value="{{ old('tanggal_pesanan', $p?->tanggal_pesanan) }}"
            required>
    </div>

    <div style="margin-bottom:18px;">
        <label>Tanggal Pengiriman</label><br>
        <input type="date"
            name="tanggal_pengiriman"
            value="{{ old('tanggal_pengiriman', $p?->tanggal_pengiriman) }}"
            required>
    </div>

    <h2>Produk</h2>
    @for($i = 0; $i < max(3, $item->count()); $i++)
        <div style="margin-bottom:8px;">
            <select name="item[{{ $i }}][id_produk]"
                style="width:250px;">
                <option value="">-- Pilih Produk --</option>
                @foreach($produk as $x)
                    <option value="{{ $x->id_produk }}"
                        @selected(old("item.$i.id_produk", $item[$i]->id_produk ?? '') == $x->id_produk)>
                        {{ $x->nama }}
                    </option>
                @endforeach
            </select>
            <input type="number"
                min="1"
                name="item[{{ $i }}][jumlah]"
                placeholder="Jumlah"
                value="{{ old("item.$i.jumlah", $item[$i]->jumlah ?? '') }}">
        </div>
    @endfor

    <button type="submit" class="btn">
        Simpan Pesanan
    </button>
</form>
@endsection
