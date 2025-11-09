<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Hello Nama dan NIM</title>
</head>
<body>
    <h1>Selamat Datang di web Nama</h1>
    <?php if (isset($mvc)) { echo $mvc; } ?>
</body>
</html>
