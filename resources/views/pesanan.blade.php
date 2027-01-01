
@extends('layout')
@section('isi')

<h1>Data Pesanan</h1>

<form method="GET">
    <input type="search" name="cari"
        value="{{ request('cari') }}"
        placeholder="Cari nomor atau customer">

    <select name="kategori">
        <option value="">Semua kategori</option>
        @foreach(['Prioritas','Reguler'] as $k)
            <option value="{{ $k }}" @selected(request('kategori') == $k)>
                {{ $k }}
            </option>
        @endforeach
    </select>

    <button class="btn">Cari</button>
</form>

<div class="kartu">
    @forelse($data as $p)
        <div class="baris">
            <div>
                {{ $p->nomor_pesanan }}

                <span class="tag {{ $p->kategori }}">
                    {{ $p->kategori }}
                </span>

                <br>

                <b>{{ $p->nama }}</b>, {{ $p->ringkas }}

                <br>
                Kirim {{ $p->tanggal_pengiriman }}
            </div>

            <div>
                @php
                    $warnaStatus = [
                        'Diserahkan SPK' => 'background:#e0e7ff;color:#4338ca;',
                        'Menunggu'       => 'background:#fef3c7;color:#92400e;',
                        'Berjalan'       => 'background:#dbeafe;color:#1d4ed8;',
                        'Ditunda'        => 'background:#ffedd5;color:#c2410c;',
                        'Selesai'        => 'background:#dcfce7;color:#15803d;',
                        'Dibatalkan'     => 'background:#fee2e2;color:#b91c1c;',
                    ];

                    $status = $p->status_monitoring;
                @endphp

                <span class="tag"
                    style="{{ $warnaStatus[$status] ?? 'background:#e5e7eb;color:#374151;' }}">
                    {{ $status }}
                </span>

                @if(
                    $p->status === 'Menunggu' &&
                    $p->spk_diserahkan_pada === null
                )
                    <a class="btn"
                        href="{{ route('pesanan.ubah', $p->id_pesanan) }}">
                        Ubah
                    </a>

                    <form method="POST"
                        action="{{ route('pesanan.batal', $p->id_pesanan) }}"
                        style="display:inline">

                        @csrf
                        @method('PUT')

                        <button class="btn" type="submit">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>

    @empty
        <p>Pesanan tidak ditemukan.</p>
    @endforelse
</div>

@endsection