<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Prodi (Magic Theme)</title>
<style>
:root{
  --bg:#160d1f; --bg2:#2a1044; --card:#1e1630; --text:#f6edff; --accent:#b37eff; --accent2:#ffd166;
  --danger:#ff4d6d;
}
*{box-sizing:border-box}
body{
  margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto;
  color:var(--text);
  background: radial-gradient(900px 700px at 15% -10%, #4a1f7a 0%, transparent 60%),
              radial-gradient(600px 500px at 110% 120%, #2a1044 0%, transparent 60%),
              linear-gradient(180deg,var(--bg),var(--bg2));
  min-height:100vh; overflow-x:hidden;
}
.nav{position:sticky; top:0; z-index:10; backdrop-filter:blur(8px);
  background:rgba(22,13,31,.5); border-bottom:1px solid rgba(255,255,255,.08);
  padding:12px 20px; display:flex; gap:12px; align-items:center; justify-content:space-between;
}
.menu a{color:var(--text); text-decoration:none; margin-right:14px; padding:8px 12px; border-radius:10px}
.menu a.active{background:rgba(255,255,255,.09)}
.container{max-width:1000px; margin:30px auto; padding:0 20px;}
.card{
  background:linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
  border:1px solid rgba(255,255,255,.1);
  border-radius:18px; padding:20px; box-shadow:0 10px 30px rgba(0,0,0,.35); position:relative; overflow:hidden;
}
h1{margin:0 0 12px; font-size:28px}
.actions{display:flex; gap:10px; margin:16px 0 8px; flex-wrap:wrap}
.btn{padding:10px 14px; border-radius:12px; border:1px solid transparent; cursor:pointer; font-weight:700;
  color:#1a1022; background:var(--accent); text-decoration:none; display:inline-flex; align-items:center; gap:8px}
.btn.secondary{background:transparent; color:var(--text); border-color:rgba(255,255,255,.18)}
.btn.danger{background:var(--danger); color:#fff}
.table{width:100%; border-collapse:collapse; margin-top:10px; overflow:hidden; border-radius:14px}
.table th,.table td{padding:12px 14px; text-align:left; border-bottom:1px solid rgba(255,255,255,.08)}
.table thead th{background:rgba(255,255,255,.08); font-size:14px; letter-spacing:.3px}

.sparkle{position:fixed; width:3px; height:3px; background:#fff; border-radius:50%; box-shadow:0 0 10px #fff, 0 0 20px #b37eff; opacity:.85;
  animation: sparkle 3s linear infinite;
}
@keyframes sparkle{
  0%{transform:translateY(0) scale(.8); opacity:.3}
  50%{transform:translateY(-20px) scale(1.2); opacity:1}
  100%{transform:translateY(0) scale(.8); opacity:.3}
}

/* Wizard */
.wizard{
  position:fixed; right:-140px; top:30vh; width:120px; z-index:0; opacity:.95;
  animation: glide 16s linear infinite, floaty 2.6s ease-in-out infinite;
  filter: drop-shadow(0 10px 25px rgba(179,126,255,.4));
}
@keyframes glide{
  0%{ transform: translateX(0) translateY(0) }
  25%{ transform: translateX(-35vw) translateY(-20px) }
  50%{ transform: translateX(-70vw) translateY(10px) }
  75%{ transform: translateX(-100vw) translateY(-25px) }
  100%{ transform: translateX(-130vw) translateY(0) }
}
@keyframes floaty{0%,100%{transform-origin:center}50%{transform-origin:center}}

.magic-circle{
  position:fixed; left:40px; bottom:40px; width:120px; height:120px; border-radius:50%;
  border:2px dashed rgba(255,255,255,.25);
  box-shadow:0 0 20px rgba(179,126,255,.4), inset 0 0 30px rgba(255,255,255,.06);
  animation: pulse 2.5s ease-in-out infinite;
}
@keyframes pulse{0%,100%{transform:scale(.98)}50%{transform:scale(1.03)}}
</style>
</head>
<body>
<!-- sparkles -->
<?php for($i=0; $i<40; $i++): $x=rand(0,100); $y=rand(0,100); $d=rand(0,30)/10; ?>
  <div class="sparkle" style="left:<?php echo $x; ?>vw; top:<?php echo $y; ?>vh; animation-delay:-<?php echo $d; ?>s"></div>
<?php endfor; ?>

<!-- flying wizard (SVG) -->
<svg class="wizard" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg" aria-label="flying-wizard">
  <defs>
    <linearGradient id="p1" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#b37eff"/>
      <stop offset="1" stop-color="#6a4cff"/>
    </linearGradient>
  </defs>
  <!-- hat -->
  <path d="M25 90 L135 90 L85 30 Z" fill="url(#p1)" stroke="#efe3ff" stroke-width="2"/>
  <circle cx="85" cy="98" r="20" fill="#efe3ff"/>
  <!-- broom -->
  <rect x="65" y="110" width="70" height="6" rx="3" fill="#d7b37f"/>
  <path d="M132 105 L150 120 L140 130 L125 112 Z" fill="#ffd166"/>
  <!-- cloak -->
  <path d="M55 80 C75 120,115 120,135 90 L135 120 L55 120 Z" fill="#6a4cff" opacity=".8"/>
  <!-- sparkle on wand -->
  <circle cx="30" cy="85" r="5" fill="#ffd166">
    <animate attributeName="r" values="4;7;4" dur="1s" repeatCount="indefinite"/>
  </circle>
</svg>
<div class="magic-circle"></div>

<header class="nav">
  <div class="brand">🪄 SI Akademik — Prodi</div>
  <nav class="menu">
    <a href="<?php echo site_url('mahasiswa'); ?>">Mahasiswa</a>
    <a class="active" href="<?php echo site_url('prodi'); ?>">Prodi</a>
  </nav>
</header>

<main class="container">
  <div class="card">
    <h1>Program Studi</h1>
    <div class="actions">
      <a class="btn" href="<?php echo site_url('prodi/tambah'); ?>">✨ Tambah Prodi</a>
    </div>
    <table class="table">
      <thead>
        <tr><th>NO</th><th>Kode</th><th>Nama Prodi</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php $no=1; foreach ($prodi as $row): ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $row->kode_prodi; ?></td>
          <td><?php echo $row->nama_prodi; ?></td>
          <td>
            <a class="btn secondary" href="<?php echo site_url('prodi/edit/'.$row->id_prodi); ?>">✏️ Edit</a>
            <a class="btn danger" href="<?php echo site_url('prodi/hapus/'.$row->id_prodi); ?>" onclick="return confirm('Hapus data?')">🗑️ Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
