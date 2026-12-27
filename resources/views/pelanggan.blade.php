@extends('layout')
@section('isi')

<h1>Data Customer</h1>

@if(session('ok'))
    <div class="kartu" style="color:green;">
        {{ session('ok') }}
    </div>
@endif

@if(session('gagal'))
    <div class="kartu" style="color:#b91c1c;">
        {{ session('gagal') }}
    </div>
@endif

@if($errors->any())
    <div class="kartu" style="color:#b91c1c;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if($edit)
    <form class="kartu" method="POST"
        action="{{ route('pelanggan.update', $edit->id_pelanggan) }}">
        @csrf
        @method('PUT')
        <h2>Edit Customer</h2>

        <input name="nama" placeholder="Nama customer"
            value="{{ old('nama', $edit->nama) }}" required>
        <input name="telepon" placeholder="Nomor telepon"
            value="{{ old('telepon', $edit->telepon) }}">
        <input name="alamat" placeholder="Alamat"
            value="{{ old('alamat', $edit->alamat) }}">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('pelanggan') }}" class="btn">
            Batal
        </a>
    </form>
@else
    <form class="kartu" method="POST" action="{{ route('pelanggan.simpan') }}">
        @csrf
        <h2>Tambah Customer</h2>

        <input name="nama" placeholder="Nama customer"
            value="{{ old('nama') }}" required>
        <input name="telepon" placeholder="Nomor telepon"
            value="{{ old('telepon') }}">
        <input name="alamat" placeholder="Alamat"
            value="{{ old('alamat') }}">
        <button type="submit" class="btn">Simpan Customer</button>
    </form>
@endif

<div class="kartu">
    <h2>Daftar Customer</h2>

    @forelse($data as $c)
        <div class="baris" style="padding:15px; margin-bottom:12px;
            background:white; border-radius:12px;">
            <div style="margin-bottom:12px;">
                <b>{{ $c->nama }}</b><br>
                {{ $c->telepon ?: '-' }}<br>
                {{ $c->alamat ?: '-' }}
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('pelanggan.edit', $c->id_pelanggan) }}"
                    class="btn">
                    Edit
                </a>
            </div>
        </div>
    @empty
        <p>Belum ada data customer.</p>
    @endforelse
</div>

@endsection