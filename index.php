<?php
// Mulai session
session_start();

// Cek jika pengguna sudah login
$is_logged_in = isset($_SESSION['nomor_induk']);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link rel="icon" type="images/x-icon" href="assets/img/favicon.png" />
    <title>Kuesioner PNP</title>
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
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
    <link href="assets/vendor/aos/aos.css" rel="stylesheet" />
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" />
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet" />
    <script src="assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/purecounterjs@1.1.0/dist/purecounter.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  
    <!-- ApexCharts library -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  </head>

  <body class="index-page">
    <header id="header" class="header d-flex align-items-center sticky-top">
      <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0 ms-4">
          <img src="assets/img/head2.png" alt="" />
        </a>

        <!-- navbar -->
        <nav id="navmenu" class="navmenu me-2">
          <ul class="me-5">
            <li><a href="#hero" class="nav-klik">Beranda</a></li>
            <li class="dropdown">
              <a href="#" class="nav-klik"><span>Kuesioner</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul class="login-btn">
                <li><a href="kuesioner/mahasiswa.php">Kuesioner Mahasiswa</a></li>
                <li><a href="kuesioner/kepuasan_dosen.php" >Kuesioner Kepuasan Dosen</a></li>
                <li><a href="kuesioner/kepuasan_tendik.php">Kuesioner Kepuasan Tendik</a></li>
                <li><a href="kuesioner/kepuasan_mitra.php">Kuesioner Kepuasan Mitra PNP</a></li>
              </ul>
            </li>
            <li><a href="#laporan" class="nav-klik">Laporan</a></li>
            <li><a href="#contact" class="nav-klik me-4">Contact</a></li>
            <li class="login-bg">
            <?php if ($is_logged_in): ?>
            <!-- Logout -->
            <form action="logout.php" method="POST">
            <button type="submit" class="btn login-bg" style="font-family: 'Poppins', sans-serif; font-size: 16px;" onclick="return confirm('yakin akan melakukan logout?')">Logout</button>
            </form>
            <li class="nav-item dropdown">
                            <a href="gantipw.php" data-bs-toggle="dropdown" id="user-icon" class="" data-bs-toggle="tooltip" title="Hi, <?php echo $_SESSION['nomor_induk']; ?>">
                            <i class="fa-solid fa-circle-user" style="font-size: 30px;"></i> 
                            </a>
                            <div class="dropdown-menu">
                                <a href="gantipw.php" class="" style="font-size: 15px; padding: 5px 10px;">Ganti Password</a>
                            </div>
                        </li>
            <!-- <li>
            <a href="">
            <i class="fa-solid fa-circle-user"></i>
            </a>
            </li> -->
            <?php else: ?>
            <!-- Login -->
            <form action="login.php" method="POST">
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

    <main class="main">
      <!-- Page Utama -->
      <section id="hero" class="hero section dark-background">
        <img src="assets/img/pnpbg.jpg" alt="" data-aos="fade-in" />

        <div class="container text-center" data-aos="fade-up" data-aos-delay="100">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <h2>Satuan Penjaminan Mutu</h2>
              <p>Politeknik Negeri Padang</p>
            </div>
          </div>
        </div>
      </section>
      <!-- end page utama -->

      <!-- Kategori Kuesioner -->
      <section id="what-we-do" class="what-we-do section">
        <div class="container section-title" data-aos="fade-up">
          <h2>Kuesioner</h2>
          <p>Kategori Kuesioner</p>
        </div>

        <div class="container text-center">
          <div class="row">
            <!-- mahasiswa -->
            <div class="col-md-3 mt-3" data-aos="fade-up" data-aos-delay="300">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <a href="kuesioner/mahasiswa.php" class="card-img-top mb-3"><img src="assets/img/icon.png" alt="" class="card-img-top rounded" /></a>
                <a href="" class="klik-kuesioner"><h4>Mahasiswa</h4></a>
                <p>Kuesioner di isi oleh Mahasiswa</p>
              </div>
            </div>
            <!-- end mahasiswa -->

            <!-- dosen -->
            <div class="col-md-3 mt-3" data-aos="fade-up" data-aos-delay="300">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <a href="kuesioner/kepuasan_dosen.php" class="card-img-top mb-3"><img src="assets/img/icon2.png" alt="" class="card-img-top rounded" /></a>
                <a href="" class="klik-kuesioner"><h4>Dosen</h4></a>
                <p>Kuesioner di isi oleh Dosen</p>
              </div>
            </div>
            <!-- End dosen -->

            <!-- tendik -->
            <div class="col-md-3 mt-3" data-aos="fade-up" data-aos-delay="300">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <a href="kuesioner/kepuasan_tendik.php" class="card-img-top mb-3"><img src="assets/img/icon3.png" alt="" class="card-img-top rounded" /></a>
                <a href="" class="klik-kuesioner"><h4>Tenaga Pendidik</h4></a>
                <p>Kuesioner di isi oleh Tenaga Pendidik</p>
              </div>
            </div>
            <!-- End tendik -->

            <!-- Mitra -->
            <div class="col-md-3 mt-3" data-aos="fade-up" data-aos-delay="400">
              <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                <a href="kuesioner/kepuasan_mitra.php" class="card-img-top mb-3"><img src="assets/img/icon4.png" alt="" class="card-img-top rounded" /></a>
                <a href="" class="klik-kuesioner"><h4>Mitra PNP</h4></a>
                <p>Kuesioner di isi oleh Mitra PNP</p>
              </div>
            </div>
            <!-- End Mitra -->
          </div>
        </div>
      </section>
      <!-- end kategori kuesioner -->

      <!-- total responden -->
      <div class="container section-title mt-5" data-aos="fade-up">
        <h2>Total Responden</h2>
        <section id="stats" class="stats section">
          <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">


<!-- Responden Tendik -->
<?php
include 'koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk menghitung jumlah id unik mahasiswa
$sql_unique_id = "SELECT COUNT(DISTINCT id_user) AS total_unique_id
FROM (
    SELECT id_user FROM jawaban_responden_pembelajaran
    UNION
    SELECT id_user FROM jawaban_responden_mahasiswa
) AS combined_users;

";
$result_unique_id = $koneksi->query($sql_unique_id);

if ($result_unique_id->num_rows > 0) {
    $row_unique_id = $result_unique_id->fetch_assoc();
    $counter_value_mhs = $row_unique_id['total_unique_id']; // Jumlah id unik
} else {
    $counter_value_mhs = 0;
}

$koneksi->close();
?>
              <div class="col-lg-3 col-md-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="<?php echo $counter_value_mhs; ?>" data-purecounter-duration="1" class="purecounter"></span>
                  <p>Responden Mahasiswa</p>
                </div>
              </div>

<!-- Responden Dosen -->
<?php
include 'koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk menghitung jumlah id unik
$sql_unique_id = "SELECT COUNT(DISTINCT id_user) AS total_unique_id FROM jawaban_responden_dosen";
$result_unique_id = $koneksi->query($sql_unique_id);

if ($result_unique_id->num_rows > 0) {
    $row_unique_id = $result_unique_id->fetch_assoc();
    $counter_value_dosen = $row_unique_id['total_unique_id']; // Jumlah id unik
} else {
    $counter_value_dosen = 0;
}

$koneksi->close();
?>

              <div class="col-lg-3 col-md-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="<?php echo $counter_value_dosen; ?>" data-purecounter-duration="1" class="purecounter"></span>
                  <p>Responden Dosen</p>
                </div>
              </div>

<!-- Responden Tendik -->
<?php
include 'koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk menghitung jumlah id unik
$sql_unique_id = "SELECT COUNT(DISTINCT id_user) AS total_unique_id FROM jawaban_responden_tendik";
$result_unique_id = $koneksi->query($sql_unique_id);

if ($result_unique_id->num_rows > 0) {
    $row_unique_id = $result_unique_id->fetch_assoc();
    $counter_value_tendik = $row_unique_id['total_unique_id']; // Jumlah id unik
} else {
    $counter_value_tendik = 0;
}

$koneksi->close();
?>
              <div class="col-lg-3 col-md-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="<?php echo $counter_value_tendik; ?>" data-purecounter-duration="1" class="purecounter"></span>
                  <p>Responden Tendik</p>
                </div>
              </div>

<!-- Responden Mitra -->
<?php
include 'koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk menghitung jumlah email unik
$sql_unique_email = "SELECT COUNT(DISTINCT email) AS total_unique_email FROM jawaban_responden_mitra";
$result_unique_email = $koneksi->query($sql_unique_email);

if ($result_unique_email->num_rows > 0) {
    $row_unique_email = $result_unique_email->fetch_assoc();
    $counter_value_mitra = $row_unique_email['total_unique_email']; // Jumlah email unik
} else {
    $counter_value_mitra = 0;
}

$koneksi->close();
?>
              <div class="col-lg-3 col-md-6">
                <div class="stats-item text-center w-100 h-100">
                  <span data-purecounter-start="0" data-purecounter-end="<?php echo $counter_value_mitra; ?>" data-purecounter-duration="1" class="purecounter"></span>
                  <p>Responden Mitra</p>
                </div>


              </div>
            </div>
          </div>
        </section>
      </div>
      <!-- end total responden -->

      <!-- laporan -->
      <div id="laporan" class="container section-title mt-5" data-aos="fade-up">
        <h2>Laporan Grafik</h2>
        <div class="row">
    <div class="col-md-3">
      <select id="chartSelector" class="form-select laporan">
        <option value="A">Kuesioner Kepuasan Dosen</option>
        <option value="B">Kuesioner Kepuasan Mitra</option>
        <option value="C">Kuesioner Kepuasan Tendik</option>
        <option value="D">Kuesioner Kepuasan Mahasiswa</option>
        <option value="E">Kuesioner Kepuasan Pembelajaran</option>
      </select>
    </div>
  </div>
        <div class="row align-items-center justify-content-between"></div>
        <div class="col">
          <div class="card card-kita">
            <div class="card-body"></div>
            <div id="chart2"></div>
          </div>
        </div>
      </div>
      <!-- end laporan -->

      <!-- Contact -->
      <section id="contact" class="contact section">
        <div class="container section-title" data-aos="fade-up">
          <h2>Contact and Message</h2>
        </div>

        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
          <div class="row gy-4">
            <div class="col-lg-5">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <a
                  href="https://www.google.co.id/maps/place/Politeknik+Negeri+Padang/@-0.9145679,100.4635761,17z/data=!3m1!4b1!4m6!3m5!1s0x2fd4b7be9e52a171:0x609ef1cc57a38e32!8m2!3d-0.9145679!4d100.466151!16s%2Fm%2F03h10dp?entry=ttu&g_ep=EgoyMDI0MTAyOS4wIKXMDSoASAFQAw%3D%3D"
                  target="_blank"
                  ><i class="bi bi-geo-alt flex-shrink-0"></i
                ></a>
                <div>
                  <h3>Address</h3>
                  <a
                    href="https://www.google.co.id/maps/place/Politeknik+Negeri+Padang/@-0.9145679,100.4635761,17z/data=!3m1!4b1!4m6!3m5!1s0x2fd4b7be9e52a171:0x609ef1cc57a38e32!8m2!3d-0.9145679!4d100.466151!16s%2Fm%2F03h10dp?entry=ttu&g_ep=EgoyMDI0MTAyOS4wIKXMDSoASAFQAw%3D%3D"
                    target="_blank"
                    class="nav-klik"
                    ><p>Kampus Politeknik Negeri Padang, Limau Manis, Kecamatan Pauh, Kota Padang, 25164</p></a
                  >
                </div>
              </div>

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Call Us</h3>
                  <p>Telp. (0751)72590</p>
                  <p>Fax. (0751)72576</p>
                </div>
              </div>

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email</h3>
                  <p>spm@pnp.ac.id</p>
                </div>
              </div>
            </div>

            <!-- contact form -->
            <div class="col-lg-7">
            <form id="contact-form-email" action="https://formspree.io/f/xrbgwwee" method="POST" data-aos="fade-up" data-aos-delay="500" onsubmit="redirectToThankYouPage(event)">
            <div class="row gy-4">
            <div class="col-md-6">
          <input type="text" id="full-name" name="full-name" class="form-control" placeholder="Your Name" required="" />
          </div>

          <div class="col-md-6">
          <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required="" />
          </div>

          <div class="col-md-12">
          <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required="" />
          </div>

          <div class="col-md-12">
         <textarea class="form-control" type="text" id="message" name="message" rows="6" placeholder="Message" required=""></textarea>
          </div>

        <div class="col-md-12">
        <button type="submit" class="btn btn-login text-white" name="simpan" style="width: 640px; background-color: #fb6a27">Kirim</button>
         </div>
        </div>
        </form>

<script>
function redirectToThankYouPage(event) {
    event.preventDefault(); // Menghentikan pengiriman formulir secara otomatis

    // Mengirimkan formulir menggunakan fetch
    var form = document.getElementById('contact-form-email');
    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json' // Pastikan menerima respons JSON
        }
    }).then(function(response) {
        if (response.ok) {
            // Redirect ke file lokal terimakasih.html setelah pengiriman berhasil
            window.location.href = "thankspage/terimakasih.php"; // Ganti dengan path yang sesuai
        } else {
            alert("Gagal mengirim pesan, silakan coba lagi.");
        }
    }).catch(function(error) {
        console.log(error); // Debugging error
        alert("Terjadi kesalahan, silakan coba lagi.");
    });
}
</script>

            </div>
            <!-- End Contact Form -->
          </div>
        </div>
      </section>
      <!-- end Contact -->
    </main>

    <footer id="footer" class="footer light-background">
      <div class="container copyright text-center mt-4">
        <p>© Satuan Penjaminan Mutu</p>
      </div>
    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>


    <script src="assets/js/script.js"></script>
    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    

    <!-- Inisialisasi Tooltip -->
    <script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    </script>


    


    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

    <script>
  // Variabel untuk menyimpan chart yang sedang aktif
  var currentChart;

  // Fungsi untuk mengambil data dari API atau file PHP berdasarkan chart yang dipilih
  function fetchDataForChart(chartType) {
    let url;

    // Tentukan URL untuk masing-masing chart
    switch (chartType) {
      case 'A':
        url = 'grafik/dosen.php'; // Endpoint untuk Chart A
        break;
      case 'B':
        url = 'grafik/mitra.php'; // Endpoint untuk Chart B
        break;
      case 'C':
        url = 'grafik/tendik.php'; // Endpoint untuk Chart C
        break;
      case 'D':
        url = 'grafik/mahasiswa.php'; // Endpoint untuk Chart D
        break;
      case 'E':
        url = 'grafik/pembelajaran.php'; // Endpoint untuk Chart E
        break;
      default:
        console.error("Unknown chart type");
        return;
    }

    // Ambil data untuk chart tertentu
    fetch(url)
      .then(response => response.json())
      .then(data => {
        // Proses data dan panggil fungsi renderChart untuk menampilkan chart
        renderChart(chartType, data);
      })
      .catch(error => console.error('Error fetching data:', error));
  }

  // Fungsi untuk merender chart berdasarkan data yang diterima
  function renderChart(chartType, data) {
    let categories = [];
    let durations = [];

    // Proses data berdasarkan jenis chart yang dipilih
    if (chartType === 'A') {
      // Proses data untuk Chart A
      categories = ["Tata pamong, tata kelola", "Kerja sama", "Mahasiswa", "SDM", "Keuangan, sarpras", "Pendidikan", "P3M"];
      durations = [
        data[0].t_pamong_t_kelola,
        data[0].kerja_sama,
        data[0].mahasiswa,
        data[0].sdm,
        data[0].keuangan_sarpas,
        data[0].pendidikan,
        data[0].p3m
      ];
    } else if (chartType === 'B') {
      categories = ["umum", "p3m"];
      durations = [
        data[0].umum,
        data[0].p3m
      ];
    } else if (chartType === 'C') {
      // Proses data untuk Chart C
      categories = [
        "Tata pamong, tata kelola", "Mahasiswa", "SDM", "Keuangan, sarpras", "Pendidikan", "P3M"
      ];
      durations = [
        data[0].tata_pamong_tata_kelola,
        data[0].mahasiswa,
        data[0].sdm,
        data[0].keuangan_sarpras,
        data[0].pendidikan,
        data[0].p3m
      ];
    } else if (chartType === 'D') {
      // Proses data untuk Chart D
      categories = ["tata pamong", "kerja sama", "mahasiswa baru", "mahasiswa layanan", "mahasiswa pustaka", "mahasiswa akademik", "sdm", "keusarpas", "pendidikan", "p3m"];
      durations = [
        data[0].tata_pamong,
        data[0].kerja_sama,
        data[0].mahasiswa_baru,
        data[0].mahasiswa_layanan,
        data[0].mahasiswa_pustaka,
        data[0].mahasiswa_akademik,
        data[0].SDM,
        data[0].keusarpras,
        data[0].pendidikan,
        data[0].p3m
      ];
    } else if (chartType === 'E') {
      // Proses data untuk Chart E
      categories = ["Reliable", "responsiveness", "Assurance", "Empaty", "Tangible"];
      durations = [
        data[0].reliable,
        data[0].responsiveness,
        data[0].assurance,
        data[0].empaty,
        data[0].tangible
      ];
    }

    // Menyiapkan opsi chart
    var options = {
      series: [
        {
          name: "indikasi",
          data: durations,
        },
      ],
      chart: {
        height: 350,
        type: "bar",
        zoom: { enabled: false },
      },
      plotOptions: {
        bar: { distributed: true },
      },
      colors: ["#FF6600", "#FF7F00", "#FF9900", "#FFB300", "#FFCC00", "#FFD11A", "#FFDB33"],
      dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
          const value = opts.w.config.series[opts.seriesIndex].data[opts.dataPointIndex];
          if (value > 0.75) return "Sangat Baik";
          else if (value > 0.5) return "Baik";
          else if (value > 0.25) return "Cukup";
          else return "Kurang";
        },
      },
      stroke: { curve: "straight" },
      title: { text: "Grafik Laporan Kuesioner", align: "left" },
      grid: { row: { colors: ["#f3f3f3", "transparent"], opacity: 0.5 } },
      xaxis: { categories: categories },
      tooltip: {
        y: {
          formatter: function (val) {
            if (val > 0.75) return "Sangat Baik";
            else if (val > 0.5) return "Baik";
            else if (val > 0.25) return "Cukup";
            else return "Kurang";
          },
        },
      },
    };

    // Hancurkan chart lama dan render chart baru
    if (currentChart) currentChart.destroy();
    currentChart = new ApexCharts(document.querySelector("#chart2"), options);
    currentChart.render();
  }

  // Fungsi untuk mengganti chart yang ditampilkan berdasarkan pilihan dropdown
  function showChart(chartType) {
    fetchDataForChart(chartType);
  }

  // Inisialisasi chart pertama (Chart A) saat halaman pertama kali dimuat
  document.addEventListener("DOMContentLoaded", function () {
    // Render Chart A sebagai default
    showChart("A");

    // Event listener untuk dropdown pemilihan chart
    document.getElementById("chartSelector").addEventListener("change", function () {
      var selectedChart = this.value;
      showChart(selectedChart);
    });
  });
</script>



  </body>
</html>