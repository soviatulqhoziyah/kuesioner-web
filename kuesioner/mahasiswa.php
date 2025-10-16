<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['level'] !== 'mahasiswa') {
  echo "<script>
            alert('Anda tidak memiliki hak akses sebagai mahasiswa!, silahkan login ulang sebagai mahasiswa');
            window.location.href = '../index.php';
          </script>";
    exit();
}
$is_logged_in = isset($_SESSION['nomor_induk']);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="images/x-icon" href="../assets/img/favicon.png" />
    <title>Login Page</title>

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
    <link href="../assets/css/main2.css" rel="stylesheet" />
    <script src="../assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="../assets/vendor/bootstrap/js/apexcharts.js"></script>
  </head>
  <body style="height: 100vh; background-image: url('../assets/img/menumhs.png'); background-size: cover; background-position: center;">
    <div class="container" style="height: 100vh">
      <div class="row h-100 align-items-center">
        <div class="col-sm-5 mx-auto">
          <div class="card border-0 shadow rounded-3">
            <div class="card-body p-4 p-sm-5">
              <h3 class="card-title text-center mb-5 fs-5">Pilih Kuesioner</h3>
              <form method="POST" action="">
                <div class="d-grid">
                  <a class="btn btn-login text-uppercase fw-bold" type="submit" style="background-color: #fb6a27; color: white"name="submit" href="kepuasan_pembelajaran.php">Kuesioner Kepuasan Pembelajaran</a>
                </div>
                <div class="d-grid mt-3">
                  <a class="btn btn-login text-uppercase fw-bold" type="submit" style="background-color: #fb6a27; color: white"name="submit" href="kepuasan_mahasiswa.php">Kuesioner Kepuasan Mahasiswa</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
