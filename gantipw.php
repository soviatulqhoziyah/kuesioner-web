<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika session tidak ditemukan, logout otomatis
    session_unset();
    session_destroy();
    echo "<script>
            alert('sebelum melakukan ganti password akun, silahkan login terlebih dahulu');
            window.location.href = 'login.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="images/x-icon" href="assets/img/favicon.png" />
  <title>Ganti Password Form</title>
  <link rel="stylesheet" href="./assets/css/login.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <div class="wrapper">
    <form method="POST" action="">
      <h4>Change Password</h4>

      <div class="input-group mb-4 mt-5">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-user'></i></span>
      <input type="text" name="nomor_induk" class="form-control py-3" placeholder="Username" aria-label="Username" value="<?= ($_SESSION['nomor_induk'])?>" aria-describedby="basic-addon1">
      </div>

      <div class="input-group mb-4">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-lock-alt' ></i></span>
      <input type="password" name="old_password" class="form-control py-3" placeholder="Old Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>

      <div class="input-group mb-4">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-lock-alt' ></i></span>
      <input type="password" name="new_password" class="form-control py-3" placeholder="New Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>

      <div class="input-group mb-4">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-lock-alt' ></i></span>
      <input type="password" name="confirm_password" class="form-control py-3" placeholder="Confirm New Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>


      <button type="submit" class="btn"onclick="return confirm('yakin akan mengganti password? password lama akan hilang total!!!')">Change Password</button>
    </form>

    <?php

// Cek apakah pengguna sudah login
if (!isset($_SESSION["login"])) {
    echo "<script>
    alert('Please login first');
    window.location.href = 'login.php';  // Ganti ke halaman login jika belum login
    </script>";
    exit();
}

if (isset($_POST['nomor_induk'], $_POST['old_password'], $_POST['new_password'], $_POST['confirm_password'])) {
    $id = $_POST['nomor_induk'];
    $old_pw = md5($_POST['old_password']);
    $new_pw = md5($_POST['new_password']);
    $confirm_pw = md5($_POST['confirm_password']);

    // Validasi apakah password baru dan konfirmasi password sama
    if ($new_pw !== $confirm_pw) {
        echo "New password and confirmation do not match.";
        exit();
    }

    include 'koneksi.php';
    if (!$koneksi) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    // Ambil password lama dan periksa kecocokannya
    $stmt = $koneksi->prepare("SELECT * FROM user WHERE (nim=? OR nip=?) AND password=?");
    $stmt->bind_param("sss", $id, $id, $old_pw);
    $stmt->execute();
    $result = $stmt->get_result();

    if (mysqli_num_rows($result) > 0) {
        // Jika password lama cocok, lakukan update password
        $stmt = $koneksi->prepare("UPDATE user SET password=? WHERE (nim=? OR nip=?)");
        $stmt->bind_param("sss", $new_pw, $id, $id);
        if ($stmt->execute()) {
            echo "<script>
            alert('Password changed successfully');
            window.location.href = 'index.php';  // Redirect ke halaman utama setelah berhasil
            </script>";
        } else {
            echo "<script>
            alert('Gagal menyimpan');
            </script>";
        }
    } else {
      echo "<script>
      alert('Password lama salah');
      </script>";
    }

    $stmt->close();
}
?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
