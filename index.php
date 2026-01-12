<?php
session_start();
include "koneksi.php";

// Set Identitas Utama ke Muhammad Ardhi Al-irsyad
$nama = "Muhammad Ardhi Al-irsyad";
$foto_profil = "img/pp.jpg"; // Foto profil Anda

// Jika user login, ambil data dari database (opsional, jika ingin dinamis)
if (isset($_SESSION['username'])) {
  $username = $_SESSION['username'];
  $stmt = $conn->prepare("SELECT username, foto FROM user WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($row = $result->fetch_assoc()) {
    $nama = $row['username'];
    if (!empty($row['foto']) && file_exists("img/" . $row['foto'])) {
      $foto_profil = "img/" . $row['foto'];
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Daily Jurnal - Muhammad Ardhi Al-irsyad</title>
  <link rel="icon" href="img/icooon.png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* Menggunakan sistem tema dari kode pertama agar transisi halus */
    :root {
      --bs-body-bg: #ffffff;
      --bs-body-color: #212529;
      --section-bg-soft: #f8f9fa;
    }

    body.dark {
      --bs-body-bg: #212529;
      --bs-body-color: #f8f9fa;
      --section-bg-soft: #343a40;
    }

    body {
      background-color: var(--bs-body-bg);
      color: var(--bs-body-color);
      transition: 0.3s;
    }

    .bg-custom-soft {
      background-color: var(--section-bg-soft) !important;
    }

    .card {
      background-color: var(--bs-body-bg);
      color: var(--bs-body-color);
      border: none;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .carousel-item img {
      height: 500px;
      object-fit: cover;
    }

    .profile-img {
      width: 300px;
      height: 300px;
      object-fit: cover;
      border-radius: 50%;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">My Daily Jurnal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
          <li class="nav-item"><a class="nav-link" href="#aboutme">About Me</a></li>
          <li class="nav-item"><a class="nav-link btn btn-dark btn-sm text-white ms-lg-3" href="login.php">Login</a>
          </li>
          <li class="nav-item ms-2">
            <button class="btn btn-outline-secondary btn-sm" id="theme-toggle">
              <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <section id="hero" class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start text-center">
          <h1 class="display-4 fw-bold mb-3">My Jurnal: Di Sini, Saya Mencatat Logika dan Menemukan Bug Hidup.
          </h1>
          <p class="lead mb-4">
            Selamat Datang di Direktori Pribadi Saya! 'My Jurnal' adalah repository tempat saya menyimpan
            commit harian dari proses belajar, proyek, review teknologi, dan refleksi tentang dunia digital
            yang terus bergerak. Siap untuk install inspirasi?
          </p>

          <span id="tanggal" class="live-datetime"></span>
          <span id="jam" class="live-datetime"></span>
        </div>

        <div class="col-md-6 text-center mt-4 mt-md-0">
          <img src="img/img.jpeg" alt="Foto Ilustrasi Jurnal" class="hero-image img-fluid">
        </div>
      </div>
    </div>
  </section>
  <section id="article" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Article</h1>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);
        while ($row = $hasil->fetch_assoc()) {
          ?>
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row["gambar"] ?>" class="card-img-top" style="height:200px; object-fit:cover;" />
              <div class="card-body">
                <h5 class="card-title"><?= $row["judul"] ?></h5>
                <p class="card-text text-muted"><?= substr($row["isi"], 0, 100) ?>...</p>
              </div>
              <div class="card-footer bg-transparent border-0">
                <small class="text-body-secondary"><?= $row["tanggal"] ?></small>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <section id="gallery" class="text-center p-5 bg-custom-soft">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">Gallery</h1>
      <div id="carouselExample" class="carousel slide shadow" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
          <?php
          $sql_g = "SELECT * FROM gallery ORDER BY tanggal DESC";
          $hasil_g = $conn->query($sql_g);
          $active = "active";
          while ($row_g = $hasil_g->fetch_assoc()) {
            ?>
            <div class="carousel-item <?= $active ?>">
              <img src="img/<?= $row_g['gambar'] ?>" class="d-block w-100" alt="Gallery">
            </div>
            <?php $active = "";
          } ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </section>
  <section id="schedule" class="py-5">
    <div class="container">
      <h2 class="text-center display-5 fw-bold mb-5">Jadwal Kuliah & Kegiatan Mahasiswa</h2>

      <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-start">

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-white text-center schedule-header-mon">Senin</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
              <p class="card-text fw-bold mb-1">Rekayasa Perangkat Lunak</p>
              <p class="card-text small">Ruang H.3.11</p>
              <hr>
              <h6 class="card-subtitle mb-2 text-muted">14:10 - 15:50</h6>
              <p class="card-text fw-bold mb-1">Pendidikan Kewarganegaraan</p>
              <p class="card-text small">Kulino</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-white text-center schedule-header-tue">Selasa</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
              <p class="card-text fw-bold mb-1">Logika Informatika</p>
              <p class="card-text small">Ruang H.4.6</p>
              <hr>
              <h6 class="card-subtitle mb-2 text-muted">12:30 - 14:10</h6>
              <p class="card-text fw-bold mb-1">Technopreneurship</p>
              <p class="card-text small">Kulino</p>
              <hr>
              <h6 class="card-subtitle mb-2 text-muted">18:30 - 21:00</h6>
              <p class="card-text fw-bold mb-1">Sistem Operasi</p>
              <p class="card-text small">Ruang H.3.10</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-white text-center schedule-header-wed">Rabu</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">07:00 - 09:30</h6>
              <p class="card-text fw-bold mb-1">Probabilitas Dan Statistik</p>
              <p class="card-text small">Ruang H.5.11</p>
              <hr>
              <h6 class="card-subtitle mb-2 text-muted">10:20 - 12:00</h6>
              <p class="card-text fw-bold mb-1">Pemrograman Berbasis Web</p>
              <p class="card-text small">Ruang D.2.J</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-dark text-center schedule-header-thu">Kamis</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">07:00 - 08:40</h6>
              <p class="card-text fw-bold mb-1">Basis Data (teori)</p>
              <p class="card-text small">Ruang H.5.2</p>

            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-dark text-center schedule-header-fri">Jumat</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">07:00 - 08:40</h6>
              <p class="card-text fw-bold mb-1">Bahasa Inggris</p>
              <p class="card-text small">Kulino</p>
              <hr>
              <h6 class="card-subtitle mb-2 text-muted">10:20 - 12:00</h6>
              <p class="card-text fw-bold mb-1">Basis Data (praktek)</p>
              <p class="card-text small">Ruang D.2.D</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-white text-center schedule-header-sat">Sabtu</div>
            <div class="card-body">
              <p class="card-text fw-bold mb-1 text-center">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card card-custom shadow-sm border-0">
            <div class="card-header text-white text-center schedule-header-sun">Minggu</div>
            <div class="card-body">
              <p class="card-text fw-bold mb-1 text-center">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <section id="aboutme" class="text-center p-5 bg-custom-soft">
    <div class="container">
      <div class="d-sm-flex align-items-center justify-content-center">
        <div class="p-3">
          <img src="<?= $foto_profil ?>" class="profile-img border shadow" />
        </div>
        <div class="p-md-5 text-sm-start">
          <h1 class="fw-bold"><?= $nama ?></h1>
          <p class="text-muted">A11.2024.15867</p>
          <a href="https://dinus.ac.id/" class="fw-bold text-decoration-none">Universitas Dian Nuswantoro</a>
          <div class="mt-3">
            <p><i class="bi bi-geo-alt"></i> Loa Janan Ulu, Kutai Kartanegara</p>
            <p><i class="bi bi-envelope"></i> ardhialirsyad@gmail.com</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <footer class="bg-dark text-white py-4">
    <div class="container">
      <div class="d-flex justify-content-center align-items-center gap-4 mb-3">

        <a href="https://www.instagram.com/ngot.rdhinn_?igsh=MXhoMnNkNnd1OXRzdA==" class="text-white">
          <i class="bi bi-instagram footer-icon"></i>
        </a>

        <a href="https://wa.me/qr/WS7S46WODCH7M1" class="text-white">
          <i class="bi bi-whatsapp footer-icon"></i>
        </a>

        <a href="https://www.tiktok.com/@rdh.n_?_t=ZS-90sDwG20JAy&_r=1" class="text-white">
          <i class="bi bi-tiktok footer-icon"></i>
        </a>
      </div>

      <p class="text-center mb-0">&copy; Muhammad Ardhi Al-irsyad. A11.2024.15867.</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Jam Digital
    function tampilWaktu() {
      var waktu = new Date();
      document.getElementById("tanggal").innerHTML = waktu.toLocaleDateString('id-ID');
      document.getElementById("jam").innerHTML = waktu.toLocaleTimeString('id-ID');
      setTimeout(tampilWaktu, 1000);
    }
    tampilWaktu();

    // Dark Mode Toggle
    const btn = document.getElementById("theme-toggle");
    const icon = document.getElementById("theme-icon");
    btn.onclick = function () {
      document.body.classList.toggle("dark");
      if (document.body.classList.contains("dark")) {
        icon.className = "bi bi-brightness-high-fill";
      } else {
        icon.className = "bi bi-moon-stars-fill";
      }
    };
  </script>
</body>

</html>