<?php include('header.php'); ?>

<!-- Bagian CSS terpusat di tengah (100vh) -->
<div class="container d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
  <div class="text-center">
    <h1 class="display-3 mb-4">CSS</h1>
    <figure>
      <blockquote class="blockquote">
        <p>CSS adalah bahasa yang digunakan untuk mengatur tampilan dan format halaman web, seperti warna, font, dan tata letak.</p>
      </blockquote>
      <figcaption class="blockquote-footer">
        Modul Pemograman  <cite title="Source Title">Web I</cite>
      </figcaption>
    </figure>
  </div>
</div>

<!-- Row kolom untuk Kegiatan Praktikum -->
<div class="container mb-5">
  <div class="row text-center">


<!-- index.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kegiatan Praktikum PHP</title>
  <style>
    .tombol {
      background-color: #007bff;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .gambar {
      margin-top: 20px;
      text-align: center;
    }

    .gambar img {
      max-width: 80%;
      border: 2px solid #000;
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <h1>Kegiatan Praktikum</h1>

  <form method="post">
    <button type="submit" name="tampilkan" class="tombol">Tampilkan Gambar</button>
  </form>

  <?php
  if (isset($_POST['tampilkan'])) {
      echo '<div class="gambar">
            <img src="foto/css.png" alt="Gambar Praktikum">
            </div>';
      echo '<div class="gambar">
            <img src="foto/css1.png" alt="Gambar Praktikum">
            </div>'; 
      echo '<div class="gambar">
            <img src="foto/css2.png" alt="Gambar Praktikum">
            </div>';     
  }
  ?>

</body>
</html>
