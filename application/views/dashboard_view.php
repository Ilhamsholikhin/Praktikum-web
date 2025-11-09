<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Menu Utama</title>
<style>
:root{ --bg:#0d0f1a; --text:#f5f9ff; --card:#111a2d; --accent:#00e0ff; --accent2:#b37eff; }
*{box-sizing:border-box} body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto;color:var(--text);
background:radial-gradient(900px 600px at 90% -10%, #233a66 0%, transparent 60%), linear-gradient(180deg,#091022,#151a33);min-height:100vh}
.container{max-width:980px;margin:60px auto;padding:0 20px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px}
.card{background:linear-gradient(180deg,rgba(255,255,255,.06),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);
border-radius:18px;padding:22px;box-shadow:0 10px 30px rgba(0,0,0,.35)}
h1{font-size:28px;margin:0 0 10px}
p{opacity:.8}
.btn{display:inline-block;margin-top:12px;padding:10px 14px;border-radius:12px;border:1px solid transparent;text-decoration:none;font-weight:700}
.btn.gundam{background:var(--accent);color:#001018}
.btn.magic{background:var(--accent2);color:#160d1f}
</style>
</head>
<body>
<div class="container">
  <h1>Menu Utama</h1>
  <p>Pilih modul yang ingin kamu kelola.</p>
  <div class="grid">
    <div class="card">
      <h2>Mahasiswa — Tema Gundam</h2>
      <p>Kelola data Mahasiswa (Tambah/Edit/Hapus), sudah terhubung dengan Prodi & fitur Cetak.</p>
      <a class="btn gundam" href="<?php echo site_url('mahasiswa'); ?>">Buka Mahasiswa</a>
    </div>
    <div class="card">
      <h2>Prodi — Tema Sihir</h2>
      <p>Kelola Program Studi (Tambah/Edit/Hapus). Data ini dipakai sebagai relasi Mahasiswa.</p>
      <a class="btn magic" href="<?php echo site_url('prodi'); ?>">Buka Prodi</a>
    </div>
  </div>
</div>
</body>
</html>
