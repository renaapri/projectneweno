<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>company profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


</head>

<body>


  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg fixed-top">
    <div class="container">
      <header>
        <nav>
          <img src="img/logo.png" alt="" width="40" class="me-2">
        </nav>
      </header>
      <a class="navbar-brand" href="index.php">SMKN 4 Tasikmalaya</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse text-right" id="navbarText">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
           <li class="nav-item">
            <a class="nav-link" href="index.php">Beranda</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Profil
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="identitas.php">Identitas Sekolah</a></li>
              <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
              <li><a class="dropdown-item" href="visi&misi.php">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="kepalasekolah.php">Kepala Sekolah</a></li>

            </ul>
          </li>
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

  <section class="identitas py-5">
    <div class="container-fluid py-5 ">
      <div class="container text-center">
        <!-- Logo di atas -->
        <div class="mb-4">
          <h2 class="mb-4 text-primary">Identitas Kepala Sekolah</h2>
          <img src="https://smkn4tsm-frida.vercel.app/_nuxt/kepalasekolah.CDMQ7SQv.png"
            alt="Logo Sekolah" class="img-fluid rounded" style="max-width: 200px;">
        </div>

        <div class="col-md-10 ">
          <div class="card2 offset-2 h-200">
            <div class="data text-start mx-auto" style="max-width: 700px;">
              <p><b>Nama Sekolah:</b> SMK Negeri 4 Kota Tasikmalaya</p>
              <p><b>NPSN:</b> 20270653</p>
              <p><b>Alamat:</b> Jl. Depok RT 02 RW 05 Kelurahan Sukamanah, Kecamatan Purbaratu, Kota Tasikmalaya, Provinsi Jawa Barat</p>
              <p><b>Telp/Faks:</b> 0265 7528891</p>
              <p><b>Email:</b> info@smkn4-tasik.sch.id</p>
              <p><b>Tahun Berdiri:</b> 2010</p>
              <p><b>Nomor SK Pendirian:</b> 420/19/Sk.BPP/I/2012</p>
              <p><b>Tanggal SK:</b> 06 Februari 2012</p>
              <p><b>Kepemilikan:</b> Pemerintah Daerah</p>
            </div>
  </section>


  <footer style="background:#0037ec; color:white; padding:30px 50px;">
    <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">
      <div>
        <h3>Hubungi Kami</h3>
        <p>SMKN 4 Tasikmalaya</p>
        <p>Jl Depok Kel. Sukamenak Kec. Purbaratu
          Kota Tasikmalaya 46196.</p>
        <p>Email: info@smkn4-tsm.sch.id</p>
        <p>Telp: +62265312059</p>
      </div>
      <div>
        <h3>Media Sosial</h3>
        <p> <i class="fa-brands fa-facebook"></i> <a href="https://www.facebook.com/share/1ADrCBYuM3/">Facebook</a></p>
        <p> <i class="fa-brands fa-instagram"></i> <a href="https://www.instagram.com/smkn4tsmofficial?igsh=d2FoaDJmdDZoNDFs">Instagram</a></p>
      </div>
      <div>
        <h3>Link Eksternal</h3>
        <p><a href="#">Kemdikbud</a></p>
        <p><a href="#">BPS</a></p>
        <p><a href="#">Pemkot</a></p>
        <p><a href="#">Provinsi</a></p>
      </div>
    </div>
    <p style="text-align:center; margin-top:20px; font-size:14px;">
      © 2025. SMK Negeri 4 Tasikmalaya.
      All rights reserved.
    </p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>