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
.kal{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center}
.kal span{padding:5px 0;border-radius:50%}
.kal .kirim{background:#f5c400}
.kal .kini{background:#002046;color:#fff}
progress{width:100%;accent-color:#002046}
@media(max-width:900px){body{display:block}aside{width:auto}.dua{display:block}}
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

    <div class="akun">
        {{ auth()->user()->nama }}<br>
        <small>{{ ucfirst(str_replace('_', ' ', auth()->user()->peran)) }}</small>
    </div>

    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar Sistem</button>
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