<?php
session_start();
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Komunitas Kucing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="ubah.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      Komunitas Kucing
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="#">Home</a>
        <a class="nav-link" href="login.php">Daftar</a>
        <a class="nav-link" href="design.php">Design</a>
      </div>
    </div>
  </div>
</nav>

<section class="isi mt-4">
  <h2><i>Selamat Datang di Komunitas Kucing</i></h2>
  <div class="row">
    <div class="col-md-6">
      <img src="cat.jpg" class="gambar">
      <br><br>
      <a href="https://www.halodoc.com/artikel/tentang-kucing-fakta-unik-perilaku-dan-manfaatnya?srsltid=AfmBOooNnUbxhLc9BuIQGelNyo8c_BmGSL5FIHBVFtXkPlms84jM3Ujc" class ="btn btn-primary btn-sm">Informasi Lebih Lanjut</a>
    </div>

    <div class="col-md-6 deskripsi">
      <p class="merah">
        Kucing adalah hewan mamalia kecil yang dikenal dengan sifatnya yang lincah, anggun, dan penuh rasa ingin tahu. Tubuhnya lentur dengan bulu lembut yang beragam warna, serta mata tajam yang mampu melihat jelas di kondisi minim cahaya. Kucing termasuk hewan karnivora, namun dapat beradaptasi hidup bersama manusia sebagai hewa peliharaan. Mereka memiliki kebiasaan mencakar untuk menandai wilayah, merawat diri dengan menjilat bulunya, serta tidur dalam waktu lama, bisa mencapai 12-16 jam per hari. Kucing sering dianggap membawa kenyamanan dan kasih sayang, sehingga menjadi salah satu hewan peliharaan paling populer di dunia.</p>
      <p class="biru">
         Kucing seperti anjing termasuk hewan yang penyayang. Riset yang dilakukan scientificamerican mengungkapkan kucing mempelajari sendiri cara mengeluarkan bunyi meow yang bisa menarik perhatian manusia. Berikut Macam-Macam Kucing:
      </p>
      <h2>Jenis-Jenis Kucing:</h2>
      <ol>
        <li>Kucing Garong</li>
        <li>Kucing Mainan</li>
        <li>Kucing Tuan Muda</li>
        <li>Kucing Nakal</li>
        <li>dll.</li>
      </ol>
    </div>
   </div>
  </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
  </html>