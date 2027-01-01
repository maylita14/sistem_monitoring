<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Futura - Sistem Monitoring Produksi</title>
<link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;display:flex;gap:20px;padding:16px;min-height:100vh;background:#faf9f5;color:#1a1b1e;font:14px/20px 'Instrument Sans',sans-serif}
h1,h2,.angka b{font-family:Alata,sans-serif;font-weight:400}
h1{font-size:28px;margin:8px 0 20px}
h2{font-size:22px;margin:0 0 14px}
aside{width:224px;flex:none;background:#002046;color:#fff;border-radius:24px;padding:20px;display:flex;flex-direction:column;gap:6px}
aside img{height:32px;align-self:flex-start;margin-bottom:24px}
aside a,aside button{color:#fff;text-decoration:none;border:0;background:none;font:500 13px 'Instrument Sans';text-align:left;padding:10px 12px;border-radius:12px;cursor:pointer}
aside a.on{background:#f5c400;color:#002046}
aside a:hover,
aside button:hover {
    background: #f5c400;
    color: #002046;
    transition: 0.2s ease;
}
aside .akun{margin-top:auto;border-top:1px solid #1b365d;padding-top:14px}
main{flex:1;min-width:0}
.kartu{background:#d7e0f573;border-radius:24px;padding:20px;margin-bottom:18px;overflow-x:auto}
.angka{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px}
.angka div{background:#fff;border:1px solid #c4c6cf80;border-radius:16px;padding:14px;color:#002046}
.angka div:first-child{background:#fef7d6;border-color:#f5c400}
.angka b{display:block;font-size:28px}
.baris{background:#fff;border:1px solid #c4c6cf80;border-radius:16px;padding:14px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.tag{background:#002046;color:#fff;border-radius:20px;padding:3px 10px;font-size:12px}
.tag.Prioritas,.tag.kuning{background:#fef7d6;color:#002046}
.btn{display:inline-block;background:#002046;color:#fff;border:0;border-radius:20px;padding:8px 16px;font:500 13px 'Instrument Sans';text-decoration:none;cursor:pointer}
input,select{font:14px 'Instrument Sans';padding:9px 14px;border:1px solid #c4c6cf;border-radius:12px;background:#fff;margin:0 6px 10px 0}
.dua{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px;align-items:start}
.status-dua {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}
.kal{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center}
.kal span{padding:5px 0;border-radius:50%}
.kal .kirim{background:#f5c400}
.kal .kini{background:#002046;color:#fff}
progress{width:100%;accent-color:#002046}
@media(max-width:900px){body{display:block}aside{width:auto}.dua{display:block}}

/* Tombol aksi produksi */
.btn-kecil {
    display: inline-block;
    background: #002046;
    color: #fff;
    border: 0;
    border-radius: 20px;
    padding: 7px 16px;
    font: 500 13px 'Instrument Sans';
    cursor: pointer;
}

.btn-kecil:hover {
    background: #f5c400;
    color: #002046;
}

/* Form update produksi */
.form-update {
    background: #fff;
    border: 1px solid #c4c6cf;
    border-radius: 16px;
    padding: 18px;
    margin: 8px 0;
    text-align: left;
}

.form-update label {
    display: block;
    font-weight: 600;
    margin-bottom: 7px;
}

.form-update input,
.form-update select {
    width: 100%;
    max-width: 400px;
    margin-bottom: 14px;
}

.btn-simpan {
    background: #002046;
    color: #fff;
    border: 0;
    border-radius: 20px;
    padding: 9px 18px;
    cursor: pointer;
}

.btn-batal {
    background: #e5e7eb;
    color: #1a1b1e;
    border: 0;
    border-radius: 20px;
    padding: 9px 18px;
    cursor: pointer;
}


/* Tabel Daftar Pekerjaan Produksi */
.tabel-pekerjaan {
    width: 100%;
    min-width: 950px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.tabel-pekerjaan th {
    background: #002046;
    color: #fff;
    padding: 15px 14px;
    font-weight: 600;
    font-size: 13px;
    white-space: nowrap;
}

.tabel-pekerjaan th:first-child {
    border-radius: 12px 0 0 0;
}

.tabel-pekerjaan th:last-child {
    border-radius: 0 12px 0 0;
}

.tabel-pekerjaan td {
    padding: 15px 14px;
    border-bottom: 1px solid #e1e5ed;
    background: #fff;
    vertical-align: middle;
}

.tabel-pekerjaan tbody tr:hover td {
    background: #f8faff;
}

.tabel-pekerjaan td:first-child,
.tabel-pekerjaan th:first-child {
    text-align: center;
    width: 55px;
}

.tabel-pekerjaan td:nth-child(6),
.tabel-pekerjaan th:nth-child(6) {
    text-align: center;
    width: 85px;
}

.tabel-pekerjaan td:last-child,
.tabel-pekerjaan th:last-child {
    text-align: center;
    width: 110px;
}

.tabel-pekerjaan .tag {
    display: inline-block;
    white-space: nowrap;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
}

.tabel-pekerjaan .status-menunggu {
    background: #fff3cd;
    color: #856404;
}

.tabel-pekerjaan .status-berjalan {
    background: #dbeafe;
    color: #1d4ed8;
}

.tabel-pekerjaan .status-ditunda {
    background: #fee2e2;
    color: #b91c1c;
}

.tabel-pekerjaan .status-selesai {
    background: #dcfce7;
    color: #166534;
}

.form-update h3 {
    margin-top: 0;
    color: #002046;
}

.form-update input,
.form-update select {
    display: block;
    margin-top: 7px;
}

.area-tabel {
    width: 100%;
    overflow-x: auto;
    border-radius: 14px;
}

.judul-tabel {
    color: #002046;
    font-size: 17px;
    font-weight: 600;
    margin: 0 0 16px;
}


/* Tampilan Riwayat Produksi */
.filter-riwayat {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 20px;
}

.filter-riwayat input,
.filter-riwayat select {
    margin: 0;
    min-width: 220px;
    padding: 11px 14px;
}

.tabel-riwayat {
    width: 100%;
    min-width: 1250px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.tabel-riwayat th {
    background: #002046;
    color: white;
    padding: 15px 14px;
    font-size: 13px;
    white-space: nowrap;
}

.tabel-riwayat th:first-child {
    border-radius: 12px 0 0 0;
}

.tabel-riwayat th:last-child {
    border-radius: 0 12px 0 0;
}

.tabel-riwayat td {
    background: white;
    padding: 15px 14px;
    border-bottom: 1px solid #e1e5ed;
    vertical-align: middle;
    white-space: nowrap;
}

.tabel-riwayat tbody tr:hover td {
    background: #f8faff;
}

.tabel-riwayat td:first-child {
    text-align: center;
}

.tabel-riwayat .status-menunggu {
    background: #fff3cd;
    color: #856404;
}

.tabel-riwayat .status-berjalan {
    background: #dbeafe;
    color: #1d4ed8;
}

.tabel-riwayat .status-ditunda {
    background: #fee2e2;
    color: #b91c1c;
}

.tabel-riwayat .status-selesai {
    background: #dcfce7;
    color: #166534;
}

.info-riwayat {
    color: #596579;
    font-size: 13px;
    margin-bottom: 12px;
}


/* Bagian akun sidebar */
aside .akun {
    margin-top: auto;
    border-top: 1px solid #1b365d;
    padding: 18px 12px 10px;
    color: #fff;
    font-size: 15px;
    font-weight: 600;
}

/* Tombol keluar sistem */
aside .form-keluar {
    margin-top: 4px;
    width: 100%;
}

aside .tombol-keluar {
    display: block;
    width: 100%;
    padding: 13px 16px;
    background: #f5c400;
    color: #002046;
    border: none;
    border-radius: 13px;
    font: 600 14px 'Instrument Sans', sans-serif;
    text-align: center;
    cursor: pointer;
    transition: 0.2s ease;
}

aside .tombol-keluar:hover {
    background: #fff;
    color: #002046;
}

/* Label kategori pesanan */
.tag.prioritas {
    background: #fff1b8;
    color: #946200;
    border: 1px solid #f5c400;
}

.tag.reguler {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
}
</style>
</head>

<body>
<aside>
    <img src="{{ asset('images/logo.png') }}" alt="Futura">
    @if(auth()->user()->peran === 'marketing')
        @foreach([
            'dashboard'=>'Ringkasan Pesanan',
            'pesanan.baru'=>'Input Pesanan',
            'pesanan'=>'Data Pesanan',
            'pelanggan'=>'Kategori Customer',
            'monitoring'=>'Monitoring Pesanan'
        ] as $rute=>$label)
            <a href="{{ route($rute) }}"
                class="{{ request()->routeIs($rute) || ($rute=='pesanan' && request()->routeIs('pesanan.ubah')) ? 'on' : '' }}">
                {{ $label }}
            </a>
        @endforeach

    @elseif(auth()->user()->peran === 'ppic')
        <a href="{{ route('ppic.dashboard') }}"
            class="{{ request()->routeIs('ppic.dashboard') ? 'on' : '' }}">
            Dashboard PPIC
        </a>

        <a href="{{ route('ppic.antrean') }}"
            class="{{ request()->routeIs('ppic.antrean') ? 'on' : '' }}">
            Antrean Pesanan
        </a>
    @endif

    
@if(auth()->user()->peran === 'kepala_bagian')

    <a href="{{ route('produksi.dashboard') }}"
        class="{{ request()->routeIs('produksi.dashboard') ? 'on' : '' }}">
        Dashboard Produksi
    </a>

    <a href="{{ route('produksi.pekerjaan') }}"
        class="{{ request()->routeIs('produksi.pekerjaan') ? 'on' : '' }}">
        Daftar Pekerjaan
    </a>

    <a href="{{ route('produksi.riwayat') }}"
        class="{{ request()->routeIs('produksi.riwayat') ? 'on' : '' }}">
        Riwayat Produksi
    </a>

@endif


<div class="akun">
    @if(auth()->user()->peran === 'marketing')
        Marketing

    @elseif(auth()->user()->peran === 'ppic')
        PPIC

    @elseif(auth()->user()->peran === 'kepala_bagian')
        Kepala Regu Assembling
    @endif
</div>

<form method="post"
    action="{{ route('logout') }}"
    class="form-keluar">

    @csrf

    <button type="submit" class="tombol-keluar">
        Keluar Sistem
    </button>

</form>
</aside>

<main>
    @if(session('ok'))
        <p class="baris">{{ session('ok') }}</p>
    @endif

    @if($errors->any())
        <p class="baris" style="color:#ba1a1a">
            {{ $errors->first() }}
        </p>
    @endif
    @yield('isi')

</main>
</body>
</html>