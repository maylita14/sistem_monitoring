<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk — Futura Furniture</title>
<link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;background:#002046;font:14px/20px 'Instrument Sans',sans-serif;color:#1a1b1e}
.latar,.lapis{position:absolute;inset:0;width:100%;height:100%}
.latar{object-fit:cover}
.lapis{background:linear-gradient(90deg,rgba(0,32,70,.85),rgba(0,32,70,.45),rgba(0,32,70,.2))}
.halaman{position:relative;min-height:max(100vh,860px);overflow:hidden;display:flex}
main{position:relative;width:100%;max-width:1280px;margin:auto;padding:40px 56px;align-self:stretch;display:grid;grid-template-columns:1fr 1fr;gap:48px}
.kiri{display:flex;flex-direction:column;color:#fff;padding:8px 0}
.logo{height:48px;align-self:flex-start}
.judul{margin:auto 0;padding-bottom:64px;max-width:512px}
h1{font:400 48px/54px Alata,sans-serif;letter-spacing:-.5px;margin:0 0 16px}
.judul p{font-size:16px;line-height:24px;max-width:448px;margin:0;opacity:.9}
.kartu{align-self:center;justify-self:end;width:100%;max-width:448px;background:#faf9fd;border:1px solid rgba(196,198,207,.4);border-radius:24px;padding:40px;box-shadow:0 25px 50px rgba(0,0,0,.25)}
h2{font:400 28px/36px Alata,sans-serif;text-align:center;margin:0 0 24px}
label{display:block;font-size:12px;font-weight:500;margin-bottom:6px}
.isian{position:relative;margin-bottom:20px}
.isian>span{position:absolute;left:14px;top:13px;font-size:18px;color:#44474e}
.isian input{width:100%;height:46px;padding:0 46px 0 44px;border:1px solid #c4c6cf;border-radius:12px;background:#fff;font:14px 'Instrument Sans',sans-serif}
.isian input:focus{outline:2px solid #002046}
.mata{position:absolute;right:8px;top:5px;width:36px;height:36px;border:0;background:none;font-size:18px;cursor:pointer;color:#44474e}
.lupa{display:block;margin:-12px 0 20px auto;border:0;background:none;padding:0;font:500 12px 'Instrument Sans',sans-serif;color:#002046;cursor:pointer}
.tombol{width:100%;height:46px;display:flex;align-items:center;justify-content:center;gap:12px;border-radius:12px;font:600 14px 'Instrument Sans',sans-serif;cursor:pointer}
.masuk{border:0;background:#002046;color:#fff}
.google{border:1px solid #c4c6cf;background:#fff;color:#1a1b1e}
.atau{display:flex;align-items:center;gap:12px;margin:22px 0;font-size:12px;color:#44474e}
.atau::before,.atau::after{content:"";flex:1;height:1px;background:#c4c6cf}
.daftar{text-align:center;color:#44474e;margin:26px 0 0}
.daftar button{border:0;background:none;font:600 14px 'Instrument Sans',sans-serif;color:#002046;cursor:pointer}
.info{text-align:center;color:#002046;margin:16px 0 0}
.galat{text-align:center;color:#ba1a1a}
@media(max-width:1023px){main{grid-template-columns:1fr;padding:32px 24px}.kartu{justify-self:center;padding:32px}h1{font-size:32px;line-height:38px}.judul{padding:32px 0 0}}
</style>
</head>
<body>
<div class="halaman">
    <img class="latar" src="{{ asset('images/image_1.png') }}" alt="Ruang pamer furnitur Futura">
    <div class="lapis"></div>
    <main>
        <section class="kiri">
            <img class="logo" src="{{ asset('images/logo.png') }}" alt="Futura German Technology">
            <div class="judul">
                <h1>Setiap ruang berkelas berawal dari detail</h1>
                <p>Pantau setiap pesanan, kendalikan prioritas, dan pastikan proses produksi berjalan terarah.</p>
            </div>
        </section>

        <form class="kartu" method="post" action="/login">
            @csrf
            <h2>Masuk ke akun Anda</h2>
            @if($errors->any())<p class="galat">{{ $errors->first() }}</p>@endif

            <label for="username">Username</label>
            <div class="isian">
                <span class="material-symbols-outlined">person</span>
                <input id="username" type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}"
                    placeholder="Masukkan username Anda" autocomplete="username" required>
            </div>

            <label for="sandi">Kata sandi</label>
            <div class="isian">
                <span class="material-symbols-outlined">lock</span>
                <input id="sandi" type="password" name="password" placeholder="Masukkan kata sandi Anda" required>
                <button type="button" class="mata material-symbols-outlined" aria-label="Tampilkan atau sembunyikan kata sandi"
                    onclick="const s=document.getElementById('sandi');s.type=s.type==='password'?'text':'password';this.textContent=s.type==='password'?'visibility_off':'visibility'">visibility_off</button>
            </div>

            <button type="button" class="lupa" onclick="info()">Lupa kata sandi?</button>
            <button class="tombol masuk">Masuk</button>

            <div class="atau">atau</div>

            <p class="daftar">Belum punya akun? <button type="button" onclick="info()">Daftar</button></p>
            <p class="info" id="info" role="status" hidden>Fitur ini belum tersedia. Hubungi admin.</p>
        </form>
    </main>
</div>
<script>function info(){document.getElementById('info').hidden=false}</script>
</body>
</html>