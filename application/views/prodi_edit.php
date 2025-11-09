<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Edit Prodi</title>

<style>
:root{ --bg:#160d1f; --text:#f6edff; --accent:#b37eff; }
*{box-sizing:border-box} body{margin:0;background:linear-gradient(180deg,#160d1f,#2a1044);color:var(--text);font-family:system-ui,-apple-system,Segoe UI,Roboto}
.container{max-width:720px;margin:40px auto;padding:0 20px}
.card{background:linear-gradient(180deg,rgba(255,255,255,.06),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.1);border-radius:18px;padding:22px}
h1{margin:0 0 16px}
label{display:block;margin:10px 0 6px}
input{width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.08);color:var(--text)}
.actions{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap}
.btn{padding:10px 14px;border-radius:12px;border:1px solid transparent;background:var(--accent);color:#1a1022;font-weight:700;text-decoration:none;display:inline-block}
.btn.secondary{background:transparent;color:var(--text);border-color:rgba(255,255,255,.18)}
.sparkle{position:fixed;width:3px;height:3px;background:#fff;border-radius:50%;box-shadow:0 0 10px #fff, 0 0 20px #b37eff;opacity:.85;animation: sparkle 3s linear infinite;}
@keyframes sparkle{0%{transform:translateY(0) scale(.8); opacity:.3}50%{transform:translateY(-20px) scale(1.2); opacity:1}100%{transform:translateY(0) scale(.8); opacity:.3}}
</style>
<?php for($i=0; $i<25; $i++): $x=rand(0,100); $y=rand(0,100); $d=rand(0,30)/10; ?>
  <div class="sparkle" style="left:<?php echo $x; ?>vw; top:<?php echo $y; ?>vh; animation-delay:-<?php echo $d; ?>s"></div>
<?php endfor; ?>

</head><body>
<div class="container">
  <div class="card">
    <h1>✏️ Edit Prodi</h1>
    <form action="<?php echo site_url('prodi/perbaharui/'.$prd->id_prodi); ?>" method="post">
      <label for="kode_prodi">Kode Prodi</label>
      <input type="text" name="kode_prodi" id="kode_prodi" value="<?php echo $prd->kode_prodi; ?>" required>
      <label for="nama_prodi">Nama Prodi</label>
      <input type="text" name="nama_prodi" id="nama_prodi" value="<?php echo $prd->nama_prodi; ?>" required>
      <div class="actions">
        <button class="btn" type="submit">Perbaharui</button>
        <a class="btn secondary" href="<?php echo site_url('prodi'); ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
</body></html>
