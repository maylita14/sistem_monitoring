
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perintah Kerja - {{ $nomorSpk }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111;
            margin: 35px;
            font-size: 13px;
        }

        .kop {
            border-bottom: 3px solid #002046;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .kop h2 {
            margin: 0;
            color: #002046;
            font-size: 22px;
        }

        .kop p {
            margin: 4px 0;
        }

        h3 {
            text-align: center;
            text-decoration: underline;
            margin: 25px 0;
        }

        .info {
            width: 100%;
            margin-bottom: 20px;
        }

        .info td {
            padding: 5px;
            vertical-align: top;
        }

        table.detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.detail th,
        table.detail td {
            border: 1px solid #222;
            padding: 9px;
        }

        table.detail th {
            background: #e8edf5;
        }

        .catatan {
            margin-top: 25px;
        }

        .ttd-wrap {
            display: flex;
            justify-content: flex-end;
            gap: 65px;
            margin-top: 65px;
            page-break-inside: avoid;
        }

        .ttd {
            width: 210px;
            text-align: center;
        }

        .ttd .jabatan {
            font-weight: bold;
        }

        .ttd .nama {
            margin-top: 65px;
            border-top: 1px solid #111;
            padding-top: 6px;
        }

        .aksi {
            margin-bottom: 20px;
        }

        .aksi button {
            background: #002046;
            color: white;
            border: 0;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            .aksi {
                display: none;
            }

            body {
                margin: 20mm;
            }
        }
    </style>
</head>

<body>

<div class="aksi">
    <button onclick="window.print()">Cetak SPK</button>
</div>

<div class="kop">
    <h2>PT. UTAMA RAYA MOTOR</h2>
    <p>URAMI - GERMAN TECHNOLOGY</p>
    <p>Surat Perintah Kerja Produksi</p>
</div>

<h3>SURAT PERINTAH KERJA</h3>

<table class="info">
    <tr>
        <td width="160">Nomor SPK</td>
        <td width="15">:</td>
        <td><strong>{{ $nomorSpk }}</strong></td>
    </tr>
    <tr>
        <td>Nomor Pesanan</td>
        <td>:</td>
        <td>{{ $pesanan->nomor_pesanan }}</td>
    </tr>
    <tr>
        <td>Tanggal SPK</td>
        <td>:</td>
        <td>{{ now()->format('d F Y') }}</td>
    </tr>
    <tr>
        <td>Kepada</td>
        <td>:</td>
        <td>Kepala Regu Assembling</td>
    </tr>
    <tr>
        <td>Nama Customer</td>
        <td>:</td>
        <td>{{ $pesanan->nama_pelanggan }}</td>
    </tr>
    <tr>
        <td>Tanggal Pengiriman</td>
        <td>:</td>
        <td>{{ \Carbon\Carbon::parse($pesanan->tanggal_pengiriman)->format('d-m-Y') }}</td>
    </tr>
</table>

<p>
    Harap melaksanakan pekerjaan produksi sesuai dengan rincian pesanan berikut:
</p>

<table class="detail">
    <thead>
        <tr>
            <th width="50">No.</th>
            <th>Uraian Produk</th>
            <th width="120">Jumlah</th>
        </tr>
    </thead>

    <tbody>
        @foreach($detail as $i => $item)
            <tr>
                <td align="center">{{ $i + 1 }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td align="center">{{ $item->jumlah }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="catatan">
    <strong>Catatan:</strong>
    <p>
        Produksi dilaksanakan berdasarkan rincian pesanan dan target
        pengiriman yang telah ditentukan.
    </p>
</div>

<div class="ttd-wrap">
    <div class="ttd">
        <p>Mengetahui,</p>
        <p class="jabatan">PPIC</p>
        <div class="nama">( ____________________ )</div>
    </div>

    <div class="ttd">
        <p>Menyetujui,</p>
        <p class="jabatan">Kepala Regu Assembling</p>
        <div class="nama">( ____________________ )</div>
    </div>
</div>
</body>
</html>