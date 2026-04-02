<?php
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar</title>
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
              <a class="nav-link" href="index.php">Home</a>
              <a class="nav-link active" href="login.php">Daftar</a>
              <a class="nav-link" href="design.php">Design</a>
            </div>
          </div>
        </div>
      </nav>
      
      
      <section class ="isi mt-4">
          <h2 class="judul">Pendaftaran Komunitas Kucing</h2>
          <div class="form-box">
              <form action="proses_login.php" method="POST">
      
                  <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Nama Lengkap</label>
                    <div class="col-sm-6">
                        <input type="text"name="nama" class="form-control" required>
                    </div>
                  </div>
                  <hr>
      
                  <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Tanggal Lahir</label>
                    <div class="col-sm-6">
                        <input type="date"name="tanggal_lahir" class="form-control" required>
                    </div>
                  </div>
                  <hr>
      
                  <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Kelompok Umur</label>
                    <div class="col-sm-6">
                        <label class="visually-hidden" for="inlineFormSelectPref">Preference</label>
                        <select name="umur" class="form-control" required>
                            <option value="">Pilih Kelompok Umur</option>
                            <option value="Anak-anak">Anak-anak</option>
                            <option value="Remaja">Remaja</option>
                            <option value="Dewasa">Dewasa</option>
                          </select>
                    </div>
                  </div>
                  <hr>
      
                  <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Jenis Kelamin</label>
                    <div class="col-sm-6">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Laki-laki" required>
                            <label class="form-check-label">
                              Laki-laki
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Perempuan" required>
                            <label class="form-check-label">
                              Perempuan
                            </label>
                        </div>
                    </div>
                  </div>
                  <hr>
                  
                  <div class="row mb-3">
                      <label class="col-sm-6 col-form-label">Hobi</label>
                        <div class="col-sm-6">
      
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="hobi1" value="Main Game">
                              <label class="form-check-label">
                                Main Game
                              </label>
                            </div>
                            <div class="form-check">
                              <input class="form-check-input" type="checkbox" name="hobi2" value="Ngoding">
                              <label class="form-check-label">
                                Ngoding
                              </label>
                            </div>
                            <div class="form-check">
                              <input class= "form-check-input" type="checkbox" name="hobi3" value="Bermain dengan kucing">
                              <label class="form-check-label">
                                Bermain dengan kucing
                              </label>
                            </div>
                        </div>
                      </div>
                      <hr>
      
              <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Asal Daerah</label>
                    <div class="col-sm-6">
                        <input type="text" name="asal" class="form-control" required>
                    </div>
              </div>
              <hr>
      
              <div class="row mb-3">
                    <label class="col-sm-6 col-form-label">Alasan Ingin Bergabung</label>
                    <div class="col-sm-6">
                        <textarea name="alasan" class="form-control" required></textarea>
                    </div>
              </div>
              <hr>
              
              <div class="tombol">
                  <button type="submit" class="btn btn-success">KIRIM PENDAFTARAN</button>
              </div>
          </div>
        </form>
      </section>
</body>
</html>
