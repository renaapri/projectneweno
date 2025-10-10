<?php
// Array Galeri Hari Guru
$hariGuru = [
  'img/g1.JPG',
  'img/g2.JPG',
  'img/g3.JPG',
  'img/g4.JPG',
  'img/g5.JPG',
  'img/g6.JPG',
];

// Array Galeri Pelepasan Kelas XII
$pelepasan = [
  'img/per1.JPG',
  'img/per2.JPG',
  'img/per3.JPG',
  'img/per4.JPG',
  'img/per5.JPG',
  'img/per6.JPG',
];

// Array Galeri Pangandaran
$pangandaran = [
  'img/p1.jpg',
  'img/p2.JPG',
  'img/p3.JPG',
  'img/p4.JPG',
  'img/p5.JPG',
  'img/p6.JPG'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Galeri - SMKN 4 Tasikmalaya</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background: url('12.jpg') no-repeat center center fixed; background-size: cover;">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="img/logo.png" alt="" width="40" class="me-2"> SMKN 4 Tasikmalaya
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse text-right" id="navbarText">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Beranda</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Profil</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="identitas.php">Identitas Sekolah</a></li>
              <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
              <li><a class="dropdown-item" href="visi&misi.php">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="kepalasekolah.php">Kepala Sekolah</a></li>

            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="ekstrakulikuler.php">ekstrakulikuler</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="jurusan.php">jurusan</a>
          <li class="nav-item">
            <a class="nav-link" href="galeri.php">Galeri</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="identitas py-5 mt-5">
    <div class="container text-center">
      <h2 class="text-primary">Galeri</h2>

      <!-- Hari Guru -->
      <div class="my-5">
        <h3 class="text-center">Hari Guru</h3>
        <div class="gallery d-flex flex-wrap justify-content-center gap-3 py-3">
          <?php foreach ($hariGuru as $img): ?>
            <img src="<?= $img ?>" alt="Hari Guru" class="img-thumbnail" style="width: 250px;">
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Pelepasan Kelas XII -->
      <div class="my-5">
        <h3 class="text-center">Pelepasan Kelas XII 2025</h3>
        <div class="gallery d-flex flex-wrap justify-content-center gap-3 py-3">
          <?php foreach ($pelepasan as $img): ?>
            <img src="<?= $img ?>" alt="Pelepasan" class="img-thumbnail" style="width: 250px;">
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Pangandaran Beach -->
      <div class="my-5">
        <h3 class="text-center">Pangandaran Beach</h3>
        <div class="gallery d-flex flex-wrap justify-content-center gap-3 py-3">
          <?php foreach ($pangandaran as $img): ?>
            <img src="<?= $img ?>" alt="Pangandaran" class="img-thumbnail" style="width: 250px;">
          <?php endforeach; ?>
        </div>
      </div>

      <a href="index.php" class="btn btn-outline-primary mt-4">← Kembali ke Beranda</a>
    </div>
  </section>

  <!-- Footer -->