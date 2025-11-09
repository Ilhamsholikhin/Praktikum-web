<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mahasiswa (Gundam Theme)</title>
<style>
:root{
  --bg:#0a0f1f;
  --bg2:#121a35;
  --card:#0f1a3a;
  --accent:#00e0ff;
  --accent2:#ff2e63;
  --text:#e6f3ff;
  --muted:#a0b3d9;
  --ok:#2ecc71;
  --warn:#f1c40f;
  --danger:#ff4757;
}
*{box-sizing:border-box}
body{
  margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Open Sans','Helvetica Neue',sans-serif;
  color:var(--text);
  background: radial-gradient(1200px 800px at 80% -10%, #1d2a55 0%, transparent 60%),
              radial-gradient(800px 600px at -10% 110%, #222a55 0%, transparent 60%),
              linear-gradient(180deg,var(--bg),var(--bg2));
  min-height:100vh; overflow-x:hidden;
}
.nav{
  position:sticky; top:0; z-index:10;
  backdrop-filter: blur(8px);
  background:rgba(10,15,31,.6);
  border-bottom:1px solid rgba(255,255,255,.08);
  padding:12px 20px; display:flex; gap:12px; align-items:center; justify-content:space-between;
}
.brand{font-weight:700; letter-spacing:.5px}
.menu a{
  color:var(--text); text-decoration:none; margin-right:14px; padding:8px 12px; border-radius:10px;
}
.menu a.active{background:rgba(255,255,255,.08)}
.container{max-width:1100px; margin:30px auto; padding:0 20px;}
.card{
  background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
  border:1px solid rgba(255,255,255,.08);
  border-radius:18px; padding:20px; box-shadow:0 10px 30px rgba(0,0,0,.35);
  position:relative; overflow:hidden;
}
h1{margin:0 0 12px; font-size:28px}
.actions{display:flex; gap:10px; margin:16px 0 8px; flex-wrap:wrap}
.btn{
  padding:10px 14px; border-radius:12px; border:1px solid transparent; cursor:pointer; font-weight:600;
  color:#001018; background:var(--accent);
  text-decoration:none; display:inline-flex; align-items:center; gap:8px;
}
.btn.secondary{background:transparent; color:var(--text); border-color:rgba(255,255,255,.18)}
.btn.warn{background:var(--warn)}
.btn.danger{background:var(--danger); color:#fff}
.btn:hover{filter:brightness(1.06)}
.table{
  width:100%; border-collapse:collapse; margin-top:10px; overflow:hidden; border-radius:14px;
}
.table th, .table td{
  padding:12px 14px; text-align:left;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.table thead th{
  background:rgba(255,255,255,.06); font-size:14px; letter-spacing:.3px;
}
.kapsul{padding:6px 10px; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15); border-radius:100px}

.note{color:var(--muted); font-size:13px; margin-top:6px}

/* Space ornaments */
.star, .star2{
  position:fixed; inset:auto; width:2px; height:2px; background:#fff; border-radius:50%;
  opacity:.8; animation: twinkle 2s infinite ease-in-out;
}
.star2{width:3px; height:3px; opacity:.6; animation-duration:3.5s}
@keyframes twinkle { 0%,100%{opacity:.1; transform:scale(.7)} 50%{opacity:.9; transform:scale(1)} }
.moon{
  position:fixed; right:40px; top:60px; width:90px; height:90px; border-radius:50%;
  background: radial-gradient(circle at 30% 30%, #fff, #dbe7ff 60%, #aab7d4 100%);
  box-shadow:0 0 25px rgba(160,200,255,.4);
  border:1px solid rgba(255,255,255,.2);
  z-index:0; opacity:.9;
}

/* Simple Gundam-like robot (SVG) */
.robot{
  position:fixed; left:-160px; top:20vh; width:130px; z-index:0; opacity:.95;
  animation: flyAcross 14s linear infinite, bob 2.2s ease-in-out infinite;
  filter: drop-shadow(0 10px 25px rgba(0,255,255,.25));
}
@keyframes flyAcross {
  0% { transform: translateX(0) translateY(0) }
  25%{ transform: translateX(35vw) translateY(-20px) }
  50%{ transform: translateX(70vw) translateY(10px) }
  75%{ transform: translateX(100vw) translateY(-25px) }
  100%{ transform: translateX(130vw) translateY(0) }
}
@keyframes bob {
  0%,100%{ transform-origin:center; }
  50%{ transform-origin:center }
}

/* responsive */
@media (max-width:700px){
  h1{font-size:22px}
  .nav{padding:10px 14px}
  .btn{padding:9px 12px}
}
</style>
</head>
<body>
<div class="moon"></div>
<!-- sprinkle stars -->
<?php for($i=0; $i<40; $i++): $x=rand(0,100); $y=rand(0,100); $d = rand(15,50)/10; ?>
  <div class="star" style="left:<?php echo $x; ?>vw; top:<?php echo $y; ?>vh; animation-delay: -<?php echo $d; ?>s"></div>
<?php endfor; ?>
<?php for($i=0; $i<25; $i++): $x=rand(0,100); $y=rand(0,100); $d = rand(5,45)/10; ?>
  <div class="star2" style="left:<?php echo $x; ?>vw; top:<?php echo $y; ?>vh; animation-delay: -<?php echo $d; ?>s"></div>
<?php endfor; ?>

<!-- Gundam-ish robot -->
<svg class="robot" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg" aria-label="gundam-robot">
  <defs>
    <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#00e0ff"/>
      <stop offset="1" stop-color="#0066ff"/>
    </linearGradient>
    <linearGradient id="g2" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="#ff2e63"/>
      <stop offset="1" stop-color="#ffd166"/>
    </linearGradient>
  </defs>
  <!-- body -->
  <rect x="55" y="45" width="50" height="50" rx="6" fill="url(#g1)" stroke="#9be7ff" stroke-width="2"/>
  <!-- head -->
  <rect x="65" y="25" width="30" height="22" rx="4" fill="#e8f6ff" stroke="#9be7ff" stroke-width="2"/>
  <rect x="70" y="31" width="20" height="8" rx="3" fill="#00e0ff"/>
  <!-- V-fin -->
  <path d="M80 23 L60 15 L62 22 Z" fill="url(#g2)"/>
  <path d="M80 23 L100 15 L98 22 Z" fill="url(#g2)"/>
  <!-- arms -->
  <rect x="40" y="52" width="15" height="38" rx="5" fill="#c3e7ff"/>
  <rect x="107" y="52" width="15" height="38" rx="5" fill="#c3e7ff"/>
  <!-- legs -->
  <rect x="60" y="96" width="14" height="28" rx="4" fill="#c3e7ff"/>
  <rect x="86" y="96" width="14" height="28" rx="4" fill="#c3e7ff"/>
  <!-- thruster flame -->
  <path d="M57 124 C80 144, 100 144, 117 124 C103 150, 74 150, 57 124Z" fill="url(#g2)" opacity=".85">
    <animate attributeName="opacity" values=".6;1;.6" dur="1s" repeatCount="indefinite"/>
  </path>
</svg>

<header class="nav">
  <div class="brand">📚 SI Akademik — NPM 2310010145</div>
  <nav class="menu">
    <a class="active" href="<?php echo site_url('mahasiswa'); ?>">Mahasiswa</a>
    <a href="<?php echo site_url('prodi'); ?>">Prodi</a>
  </nav>
</header>

<main class="container">
  <div class="card">
    <h1>Mahasiswa</h1>
    <div class="actions">
      <a class="btn" href="<?php echo site_url('mahasiswa/tambah'); ?>">➕ Tambah</a>
      <a class="btn secondary" href="<?php echo site_url('mahasiswa/cetak'); ?>">🖨️ Cetak</a>
    </div>
    <table class="table">
      <thead>
        <tr>
          <th>NO</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach ($mahasiswa as $row): ?>
        <tr>
          <td class="kapsul"><?php echo $no++; ?></td>
          <td><?php echo $row->nim; ?></td>
          <td><?php echo $row->nama_mhs; ?></td>
          <td><?php echo isset($row->nama_prodi)? $row->nama_prodi : '-'; ?></td>
          <td>
            <a class="btn secondary" href="<?php echo site_url('mahasiswa/edit/'.$row->id_mahasiswa); ?>">✏️ Edit</a>
            <a class="btn danger" href="<?php echo site_url('mahasiswa/hapus/'.$row->id_mahasiswa); ?>" onclick="return confirm('Hapus data?')">🗑️ Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="note">Tabel ini sudah LEFT JOIN dengan Prodi. Gunakan menu di atas untuk berpindah halaman.</div>
  </div>
</main>
</body>
</html>
