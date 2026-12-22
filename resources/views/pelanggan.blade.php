@extends('layout')
@section('isi')
<h1>Kategori Customer</h1>
<form class="kartu" method="post">@csrf
    <input name="nama" placeholder="Nama customer" required><input name="telepon" placeholder="Telepon"><input name="alamat" placeholder="Alamat">
    <select name="kategori"><option>Reguler</option><option>Prioritas</option></select>
    <button class="btn">Simpan Customer</button>
</form>
<div class="kartu">
    @foreach($data as $c)
        <div class="baris">
            <div><b>{{ $c->nama }}</b> <span class="tag {{ $c->kategori }}">{{ $c->kategori }}</span><br>{{ $c->telepon }} {{ $c->alamat }}</div>
            <form method="post" action="{{ route('pelanggan.ubah',$c->id_pelanggan) }}">@csrf @method('put')
                <select name="kategori" onchange="this.form.submit()">@foreach(['Reguler','Prioritas'] as $k)<option @selected($c->kategori==$k)>{{ $k }}</option>@endforeach</select>
            </form>
        </div>
    @endforeach
</div>
@endsection