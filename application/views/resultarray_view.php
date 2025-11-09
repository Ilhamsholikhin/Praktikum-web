<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Result Array</title></head>
<body><h1>Selamat Datang di web Nama Metode Result Array</h1>
<table border="1"><thead><tr><th>NO</th><th>NIM</th><th>Nama</th></tr></thead><tbody>
<?php $no=1; foreach ($resultarray as $row): ?>
<tr><td><?php echo $no++; ?></td><td><?php echo $row['nim']; ?></td><td><?php echo $row['nama_mhs']; ?></td></tr>
<?php endforeach; ?></tbody></table>
</body></html>
