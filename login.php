<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="images/x-icon" href="assets/img/favicon.png" />
  <title>Login Form</title>
  <link rel="stylesheet" href="./assets/css/login.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
</head>
<body>
  <div class="wrapper">
    <form method="POST">
      <h1>Login</h1>

      <div class="input-group mb-4 mt-5">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-user'></i></span>
      <input type="text" name="nomor_induk" class="form-control py-3" placeholder="NIM / NIP" aria-label="Username" aria-describedby="basic-addon1">
      </div>

      <div class="input-group mb-4">
      <span class="input-group-text" id="basic-addon1" style="background-color: #fb6a27; color: #fff;"><i class='bx bxs-lock-alt' ></i></span>
      <input type="password" name="pw" class="form-control py-3" placeholder="Password" aria-label="Username" aria-describedby="basic-addon1">
      </div>

      <div class="remember-forgot mt-1 justify-content-end">
        <a href="gantipw.php">Ganti Password</a>
      </div>
      <button type="submit" name="submit" class="btn">Login</button>
    </form>
  </div>

  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $id = $_POST['nomor_induk'];
        $pw = md5($_POST['pw']);  // Hash password menggunakan md5

        include 'koneksi.php';  // Pastikan koneksi ke database sudah benar

        if (!$koneksi) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }

        // Query untuk verifikasi login
        $stmt = $koneksi->prepare("SELECT * FROM user WHERE (nim=? OR nip=?)");
        $stmt->bind_param("ss", $id, $id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Jika user ditemukan
        if (mysqli_num_rows($result) == 1) {
            $row = $result->fetch_assoc();

            // Verifikasi password menggunakan md5
            if ($pw === $row['password']) {
                $id_user = $row['id_user'];
                $level = $row['role'];

                $_SESSION["login"] = true;
                $_SESSION["nomor_induk"] = $id;
                $_SESSION["level"] = $level;
                $_SESSION["id_user"] = $id_user;

                // Redirect berdasarkan level user
                if ($level == 'dosen') {
                    header("Location: ./kuesioner/kepuasan_dosen.php");
                    exit();
                } elseif ($level == 'mahasiswa') {
                    header("Location: ./kuesioner/mahasiswa.php");
                    exit();
                } elseif ($level == 'tendik') {
                    header("Location: ./kuesioner/kepuasan_tendik.php");
                    exit();
                } elseif ($level == 'admin' || $level == 'pimpinan') {
                    header("Location: dasbor_admin/admin.php?");
                    exit();
                }
            } else {
                // Password tidak valid
                echo "<script>alert('Login gagal, Password salah');</script>";
            }
        } else {
            // Jika user tidak ditemukan
            echo "<script>alert('Login gagal, NIM/NIP tidak ditemukan');</script>";
        }

        $stmt->close();
    }
}
?>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>