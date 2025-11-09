<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Edit Mahasiswa</title>

<style>
:root{ --bg:#0a0f1f; --card:#0f1a3a; --text:#e6f3ff; --accent:#00e0ff; --danger:#ff4757; }
*{box-sizing:border-box} body{margin:0;background:linear-gradient(180deg,#0a0f1f,#121a35);color:var(--text);font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu}
.container{max-width:720px;margin:40px auto;padding:0 20px}
.card{background:linear-gradient(180deg,rgba(255,255,255,.05),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:22px}
h1{margin:0 0 16px}
label{display:block;margin:10px 0 6px}
input,select{width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);color:var(--text)}
.actions{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap}
.btn{padding:10px 14px;border-radius:12px;border:1px solid transparent;background:var(--accent);color:#001018;font-weight:700;text-decoration:none;display:inline-block}
.btn.secondary{background:transparent;color:var(--text);border-color:rgba(255,255,255,.18)}
.note{opacity:.7;margin-top:8px}
/* space ornaments */
.star{position:fixed;width:2px;height:2px;background:#fff;border-radius:50%;opacity:.7;animation:twinkle 2.4s infinite ease-in-out}
@keyframes twinkle{0%,100%{opacity:.1}50%{opacity:1}}
</style>
<?php for($i=0; $i<30; $i++): $x=rand(0,100); $y=rand(0,100); ?>
<div class="star" style="left:<?php echo $x; ?>vw; top:<?php echo $y; ?>vh"></div>
<?php endfor; ?>

</head><body>
<div class="container">
  <div class="card">
    <h1>✏️ Edit Mahasiswa</h1>
    <form action="<?php echo site_url('mahasiswa/perbaharui/'.$mahasiswa->id_mahasiswa); ?>" method="post">
      <label for="nim">NIM</label>
      <input type="text" name="nim" id="nim" value="<?php echo $mahasiswa->nim; ?>" required>
      <label for="nama_mhs">Nama Mahasiswa</label>
      <input type="text" name="nama_mhs" id="nama_mhs" value="<?php echo $mahasiswa->nama_mhs; ?>" required>
      <label for="id_prodi">Program Studi</label>
      <select name="id_prodi" id="id_prodi" required>
        <option value="">Pilih Program Studi</option>
        <?php foreach ($prodi as $ps): ?>
          <option value="<?php echo $ps->id_prodi; ?>" <?php echo ($mahasiswa->id_prodi==$ps->id_prodi?'selected':''); ?>>
            <?php echo $ps->nama_prodi; ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="actions">
        <button class="btn" type="submit">Perbaharui</button>
        <a class="btn secondary" href="<?php echo site_url('mahasiswa'); ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
</body></html>
