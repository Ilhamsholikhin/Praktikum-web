<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<title>Cetak Daftar Mahasiswa oleh Nama dan NIM</title>
<style>
body{font-family: Arial, sans-serif; font-size:12px;}
table{width:100%; border-collapse:collapse;}
th,td{border:1px solid #ddd; padding:8px; text-align:left;}
th{background:#f2f2f2;}
</style></head><body>
<h1>Daftar Mahasiswa</h1>
<table>
<thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th></tr></thead>
<tbody>
<?php foreach ($mahasiswa as $mhs): ?>
<tr>
<td><?php echo $mhs->nim; ?></td>
<td><?php echo $mhs->nama_mhs; ?></td>
<td><?php echo isset($mhs->nama_prodi)? $mhs->nama_prodi : ''; ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<script>window.print();</script>
</body></html>
