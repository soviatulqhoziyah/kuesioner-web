<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika session tidak ditemukan, logout otomatis
    session_unset();
    session_destroy();
    echo "<script>
            window.location.href = '../login.php';
          </script>";
    exit();
}

if ($_SESSION['level'] !== 'tendik') {
  echo "<script>
            alert('Anda tidak memiliki hak akses sebagai tendik!, silahkan login ulang sebagai tendik');
            window.location.href = '../index.php';
          </script>";
    exit();
}
$is_logged_in = isset($_SESSION['nomor_induk']);
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link rel="icon" type="images/x-icon" href="../assets/img/favicon.png" />
    <title>Kuesioner Kepuasan Tendik</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- Vendor CSS Files -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
    <link href="assets/vendor/aos/aos.css" rel="stylesheet" />
    <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" />
    <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="../assets/css/main.css" rel="stylesheet" />
    <script src="../assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="../assets/vendor/bootstrap/js/apexcharts.js"></script>
  </head>

  <body class="index-page">
  <header id="header" class="header d-flex align-items-center sticky-top">
      <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
        <a href="../index.html" class="logo d-flex align-items-center me-auto me-xl-0 ms-4">
          <img src="../assets/img/head2.png" alt="" />
        </a>

        <!-- navbar -->
        <nav id="navmenu" class="navmenu me-5">
          <ul class="me-5">
          <li><a href="../index.php" class="nav-klik me-5">Beranda</a></li>
          <li class="login-bg">
            <?php if ($is_logged_in): ?>
            <!-- Logout -->
            <form action="../logout.php" method="POST">
            <button type="submit" class="btn login-bg" style="font-family: 'Poppins', sans-serif; font-size: 16px;" onclick="return confirm('yakin akan melakukan logout?')">Logout</button>
            </form>
            <li class="nav-item dropdown">
                            <a href="gantipw.php" data-bs-toggle="dropdown" id="user-icon" class="" data-bs-toggle="tooltip" title="Hi, <?php echo $_SESSION['nomor_induk']; ?>">
                            <i class="fa-solid fa-circle-user" style="font-size: 30px;"></i> 
                            </a>
                            <div class="dropdown-menu">
                                <a href="../gantipw.php" class="" style="font-size: 15px; padding: 5px 10px;">Ganti Password</a>
                            </div>
                        </li>
            <?php else: ?>
            <!-- Login -->
            <form action="../login.php" method="POST">
            <button type="submit" class="btn login-bg" style="font-family: 'Poppins', sans-serif; font-size: 16px;">Login</button>
            </form>
            <?php endif; ?>
            </li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        <!-- end navbar -->
      </div>
    </header>

    <!-- header -->
    <div class="col-lg-12">
      <img src="../assets/img/kuesiotendik.png" class="img-fluid" alt="" />
    </div>
    <!-- end header -->

    <!-- kuesioner -->
    <div class="container-fluid">
      <div class="container">
      <form action="../proses_kelola/proses_tendik.php" method="post">
      <div class="row mt-4">
      <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Nama Unit Kerja (Nama Prodi, UPT, Pusat, Satuan, Akademik dan Lainnya)</label>
            <input type="text" name="nama_unit" class="form-control" placeholder="Nama Unit Kerja" required="" />
          </div> 
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Rentang Usia</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="rentang_usia">
              <option selected value="">-- rentang usia --</option>
              <option value="">20-30</option>
              <option value="">31-40</option>
              <option value="">41-50</option>
              <option value="">51-60</option>
              <option value="">61-65</option>
            </select>
          </div>
          </div>

        <div class="row">
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Jenis Kelamin</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="jenis_kelamin">
              <option selected value="">-- jenis kelamin --</option>
              <option value="L">Laki - Laki</option>
              <option value="P">Perempuan</option>
            </select>
          </div>
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Lama Mengabdi</label>
            <input type="text" name="lama_mengabdi" class="form-control" placeholder="Lama Mengabdi" required="" />
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Tenaga Kependidikan</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="tendik">
              <option selected value="">-- tenaga kependidikan --</option>
              <option value="administrasi">Administrasi</option>
              <option value="PLP">PLP</option>
              <option value="Parkom">Parkom</option>
              <option value="Pustakawan">Pustakawan</option>
              <option value="Teknisi">Teknisi</option>
            </select>
          </div>
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Tahun</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="tahun">
            <?php
            $currentYear = date("Y");
        for ($i=$currentYear; $i >= 2020 ; $i--) { 
        echo "<option value =".$i.">".$i."</opiton>";
        }
        ?>  
            </select>
          </div>
      </div>

        <!-- pertanyaan -->
<?php
include '../koneksi.php';
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk mengambil data pertanyaan
$sql = "SELECT id_pertanyaan, pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'tendik'";
$result = $koneksi->query($sql);

$no=1;

// Menampilkan data dalam card
if ($result->num_rows > 0) {
  echo '<form method="POST" action="../proses_kelola/proses_tendik.php">';
  while ($row = $result->fetch_assoc()) {

      // Menampilkan setiap judul pertanyaan dalam card
      echo '
      <div class="row mt-4">
          <div class="col-lg-12">
              <div class="card">
                  <div class="card-body">
                      <p class="card-title">'.$no++ .'. ' . htmlspecialchars($row['pertanyaan']) . '</p>
                      
                      <input type="hidden" name="pertanyaan['.$row['id_pertanyaan'].'][id_pertanyaan]" value="'.$row['id_pertanyaan'].'" required="">
                      <div class="form-check form-check-inline my-2">
                          <input class="form-check-input radius" type="radio" name="pertanyaan['.$row['id_pertanyaan'].'][nilai]" value="1" required=""/>
                          <label class="form-check-label text-orange">Kurang</label>
                      </div>
                      <div class="form-check form-check-inline my-2">
                          <input class="form-check-input radius" type="radio" name="pertanyaan['.$row['id_pertanyaan'].'][nilai]" value="2" required=""/>
                          <label class="form-check-label text-orange">Cukup</label>
                      </div>
                      <div class="form-check form-check-inline my-2">
                          <input class="form-check-input radius" type="radio" name="pertanyaan['.$row['id_pertanyaan'].'][nilai]" value="3" required=""/>
                          <label class="form-check-label text-orange">Baik</label>
                      </div>
                      <div class="form-check form-check-inline my-2">
                          <input class="form-check-input radius" type="radio" name="pertanyaan['.$row['id_pertanyaan'].'][nilai]" value="4" required=""/>
                          <label class="form-check-label text-orange">Sangat Baik</label>
                      </div>
                  </div>
              </div>
          </div>
      </div>';
  }

  echo '<button type="submit" class="btn my-3" name="update" style="width: 100px; background-color: #fb6a27; color:#ffffff;">Submit</button>';
  echo '</form>';
} else {
  echo "<p>Tidak ada pertanyaan ditemukan.</p>";
}

$koneksi->close();
?>
</form>
<!-- end pertanyaan -->
      </div>
      <!-- end kuesioner -->
    </div>

    <footer id="footer" class="footer light-background">
      <div class="container copyright text-center mt-4">
        <p>© Satuan Penjaminan Mutu</p>
      </div>
    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/php-email-form/validate.js"></script>
    <script src="../assets/vendor/aos/aos.js"></script>
    <script src="../assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="../assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="../assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="../assets/js/main.js"></script>
  </body>
</html>
