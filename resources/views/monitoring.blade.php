
@extends('layout')
@section('isi')

<h1>Monitoring Pesanan</h1>

<form method="GET">
    <select name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>

        @foreach([
            'Menunggu',
            'Berjalan',
            'Ditunda',
            'Selesai',
            'Dibatalkan'
        ] as $s)
            <option value="{{ $s }}" @selected(request('status') == $s)>
                {{ $s }}
            </option>
        @endforeach
    </select>
</form>

<div class="kartu">

    @forelse($data as $p)

        @php
            $warnaStatus = [
                'Diserahkan SPK' => 'background:#e0e7ff;color:#4338ca;',
                'Menunggu'       => 'background:#fef3c7;color:#92400e;',
                'Berjalan'       => 'background:#dbeafe;color:#1d4ed8;',
                'Ditunda'        => 'background:#ffedd5;color:#c2410c;',
                'Selesai'        => 'background:#dcfce7;color:#15803d;',
                'Dibatalkan'     => 'background:#fee2e2;color:#b91c1c;',
            ];
        @endphp

        <div class="baris">
            <div>
                <b>{{ $p->nomor_pesanan }}</b>
                <br>

                <b>{{ $p->nama }}</b>,
                {{ $p->jumlah }}x {{ $p->nama_produk }}

                <br>

                <small>
                    Kategori:
                    <b class="{{ $p->kategori == 'Prioritas' ? 'prioritas' : 'reguler' }}">
                        {{ $p->kategori }}
                    </b>
                </small>
            </div>

            <div>
                <small>
                    Target {{ $p->tanggal_pengiriman }}
                </small>

                <span class="tag"
                    style="{{ $warnaStatus[$p->status_monitoring] ?? 'background:#e5e7eb;color:#374151;' }}">
                    {{ $p->status_monitoring }}
                </span>
            </div>
        </div>

    @empty
        <p>Tidak ada pesanan.</p>
    @endforelse

</div>

@endsection