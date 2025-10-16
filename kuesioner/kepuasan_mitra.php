<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link rel="icon" type="images/x-icon" href="../assets/img/favicon.png" />
    <title>Kuesioner Kepuasan Mitra</title>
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
          <li><a href="../logout.php" class="nav-klik me-5">Beranda</a></li>
            <li class="login-bg">
            <form action="login.php" method="POST">
            <button type="submit" class="btn login-bg" style="font-family: 'Poppins', sans-serif; font-size: 16px;">Login</button>
            </form></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        <!-- end navbar -->
      </div>
    </header>

    <!-- header -->
    <div class="col-lg-12">
      <img src="../assets/img/kuesiomitra.png" class="img-fluid" alt="" />
    </div>
    <!-- end header -->

    <!-- kuesioner -->
    <div class="container-fluid">
      <div class="container">
      <form action="../proses_kelola/proses_mitra.php" method="post">
        <div class="row mt-4">
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Email</label>
            <input type="text" name="email" class="form-control" placeholder="Email" required="" />
          </div>
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Tahun</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="tahun" required="">
            <?php
            $currentYear = date("Y");
        for ($i=2020; $i <= $currentYear ; $i++) { 
        echo "<option value =".$i.">".$i."</opiton>";
        }
        ?>  
            </select>
          </div>
        </div>

        <div class="row">
        <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Nama Perusahaan / institusi</label>
            <input type="text" name="nama_perusahaan" class="form-control" placeholder="Nama Perusahaan / institusi" required="" />
          </div>
        <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Alamat Perusahaan / Institusi
            </label>
            <input type="text" name="alamat_perusahaan" class="form-control" placeholder="Alamat Perusahaan / Institusi" required="" />
          </div>    
        </div>

        <div class="row">
        <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">kota</label>
            <input type="text" name="kota" class="form-control" placeholder="Nama Perusahaan / institusi" required="" />
          </div>
        <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Negara</label>
            <input type="text" name="negara" class="form-control" placeholder="Negara" required="" />
          </div>    
        </div>

        <div class="row">
        <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Jurusan yang bekerja sama</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="jurusan" required="">
              <option selected value="">-- jurusan --</option>
              <option value="teknik_mesin">Jurusan Teknik Mesin</option>
              <option value="teknik_sipil">Jurusan Teknik Sipil</option>
              <option value="teknik_elektro">Jurusan Teknik Elektro</option>
              <option value="akuntansi">Jurusan Akuntansi</option>
              <option value="AN">Jurusan Administrasi Niaga</option>
              <option value="BI">Jurusan Bahasa Inggris</option>
              <option value="TI">Jurusan Teknologi Informasi</option>
            </select>
          </div>
          <div class="col-md-6 mt-3">
            <label for="" class="text-utama ms-1 my-1">Program Studi</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="prodi" required="">
              <option selected value="">-- prodi --</option>
              <?php
  include '../koneksi.php';
  $prodi=mysqli_query($koneksi,"SELECT * FROM prodi");
  while ($data_prodi=mysqli_fetch_array($prodi)) {
    $selected=($data_prodi['id_prodi']) ?
    'selected' : '';
    echo"<option value=".$data_prodi['id_prodi'].">".$data_prodi['nama_prodi']."</option>";
  }
  ?>
            </select>
          </div>
        </div>

        <div class="row">
        <div class="col-md-12 mt-3">
            <label for="" class="text-utama ms-1 my-1">Dalam bidang apa Bapak Ibu bekerja sama dengan Politeknik Negeri Padang (PNP)?</label>
            <select class="form-select radius custom-select" aria-label="Default select example" name="bidang" required="">
              <option selected value="">-- opsi --</option>
              <option value="Pendidikan">Pendidikan(pelatihan, magang, kuliah tamu, sertifikasi)</option>
              <option value="Penelitian">Penelitian</option>
              <option value="Pengabdian_Kepada_Masyarakat">Pengabdian Kepada Masyarakat</option>
              <option value="Pendayagunaan_sdm">Pendayagunaan SDM</option>
              <option value="Kampus_Hiring/Rekrutmen">Kampus Hiring/Rekrutmen</option>
              <option value="Pengembangan_Sistem_Informasi">Pengembangan Sistem Informasi</option>
              <option value="Project">Project</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
        </div>

        <?php
// Koneksi ke database
include '../koneksi.php';

// Memeriksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk mengambil data pertanyaan
$sql = "SELECT id_pertanyaan, pertanyaan FROM pertanyaan where role_pertanyaan = 'mitra'"; // Mengambil semua judul pertanyaan
$result = $koneksi->query($sql);

$no = 1;

// Menampilkan data dalam card
if ($result->num_rows > 0) {
    echo '<form method="POST" action="../proses_kelola/proses_mitra">'; // Membuka tag form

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
    echo '</form>'; // Menutup tag form
} else {
    echo "<p>Tidak ada pertanyaan ditemukan.</p>";
}

// Menutup koneksi
$koneksi->close();
?>
</form>
      </div>

      <!-- end kuesioner -->
    </div>

    <footer id="footer" class="footer light-background">
      <div class="container copyright text-center mt-4">
        <p>© Satuan Penjaminan Mutu</p>
        <!-- <div class="credits"> -->
        <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
        <!-- </div> -->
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
