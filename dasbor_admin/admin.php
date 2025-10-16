<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {

    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['level'] !== 'admin' && $_SESSION['level'] !== 'pimpinan') {
    echo "<script>
            alert('Anda tidak memiliki hak akses sebagai admin!, silahkan login ulang sebagai admin');
            window.location.href = '../index.php';
          </script>";
    exit();
}
?>

<?php
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = '';
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/x-icon" href="../assets/img/favicon.png" />
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <div class="wrapper">
        <aside id="sidebar" class="js-sidebar">
            <!-- Content Sidebar -->
            <div class="h-100">
                <div class="sidebar-logo">
                    <a href="#">Dasbor Admin</a>
                </div>
                <ul class="sidebar-nav">
                    <li class="sidebar-header">
                        Menu Dasbor
                    </li>
                    <!-- Hanya tampilkan item Tambah Akun untuk 'admin' -->
                    <!-- <?php if ($_SESSION['level'] === 'admin'): ?>
                    <li class="sidebar-item">
                        <a href="admin.php?page=home" class="sidebar-link">
                            <i class="fa-solid fa-comments pe-2"></i>Kontak dan Pesan
                        </a>
                    </li>
                    <?php endif; ?> -->

                    <!-- Hanya tampilkan item Cetak Laporan dan Laporan Detail untuk 'admin' dan 'pimpinan' -->
                    <?php if ($_SESSION['level'] === 'admin' || $_SESSION['level'] === 'pimpinan'): ?>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link collapsed" data-bs-target="#pages2" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fa-solid fa-file-arrow-down pe-2"></i>Cetak Laporan
                            </a>
                            <ul id="pages2" class="sidebar-dropdown list-unstyled collapse ms-2" data-bs-parent="#sidebar">
                                <li class="sidebar-item">
                                <?php if ($_SESSION['level'] === 'pimpinan'): ?>
                                    <a href="admin.php?page=cetak_mahasiswa&jurusan=<?= ($_SESSION['nomor_induk'])?>" class="sidebar-link">Kuesioner kepuasan Mahasiswa</a>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['level'] === 'admin'): ?>
                                    <a href="admin.php?page=cetak_mahasiswa" class="sidebar-link">Kuesioner kepuasan Mahasiswa</a>
                                    <?php endif; ?>
                                </li>
                                <li class="sidebar-item">
                                <?php if ($_SESSION['level'] === 'pimpinan'): ?>
                                    <a href="admin.php?page=cetak_pembelajaran&jurusan=<?= ($_SESSION['nomor_induk'])?>" class="sidebar-link">Kuesioner kepuasan Pembelajaran</a>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['level'] === 'admin'): ?>
                                    <a href="admin.php?page=cetak_pembelajaran" class="sidebar-link">Kuesioner kepuasan Pembelajaran</a>
                                    <?php endif; ?>
                                </li>
                                <li class="sidebar-item">
                                <?php if ($_SESSION['level'] === 'pimpinan'): ?>
                                    <a href="admin.php?page=cetak_dosen&jurusan=<?= ($_SESSION['nomor_induk'])?>" class="sidebar-link">Kuesioner kepuasan Dosen</a>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['level'] === 'admin'): ?>
                                    <a href="admin.php?page=cetak_dosen" class="sidebar-link">Kuesioner kepuasan Dosen</a>
                                    <?php endif; ?>
                                </li>
                                <li class="sidebar-item">
                                <?php if ($_SESSION['level'] === 'pimpinan'): ?>
                                    <a href="admin.php?page=cetak_tendik&jurusan=<?= ($_SESSION['nomor_induk'])?>" class="sidebar-link">Kuesioner kepuasan Tendik</a>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['level'] === 'admin'): ?>
                                    <a href="admin.php?page=cetak_tendik" class="sidebar-link">Kuesioner kepuasan Tendik</a>
                                    <?php endif; ?>
                                </li>
                                <li class="sidebar-item">
                                <?php if ($_SESSION['level'] === 'pimpinan'): ?>
                                    <a href="admin.php?page=cetak_mitra&jurusan=<?= ($_SESSION['nomor_induk'])?>" class="sidebar-link">Kuesioner kepuasan Mitra</a>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['level'] === 'admin'): ?>
                                    <a href="admin.php?page=cetak_mitra" class="sidebar-link">Kuesioner kepuasan Mitra</a>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link collapsed" data-bs-target="#pages" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fa-solid fa-file-lines pe-2"></i>Laporan Detail
                            </a>
                            <ul id="pages" class="sidebar-dropdown list-unstyled collapse ms-2" data-bs-parent="#sidebar">
                                <li class="sidebar-item">
                                    <a href="admin.php?page=laporan_mahasiswa" class="sidebar-link">Kuesioner kepuasan Mahasiswa</a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="admin.php?page=laporan_pembelajaran" class="sidebar-link">Kuesioner kepuasan Pembelajaran</a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="admin.php?page=laporan_dosen" class="sidebar-link">Kuesioner kepuasan Dosen</a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="admin.php?page=laporan_tendik" class="sidebar-link">Kuesioner kepuasan Tendik</a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="admin.php?page=laporan_mitra" class="sidebar-link">Kuesioner kepuasan Mitra</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <!-- Hanya tampilkan item Tambah Akun untuk 'admin' -->
                    <?php if ($_SESSION['level'] === 'admin'): ?>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-target="#posts" data-bs-toggle="collapse"
                            aria-expanded="false"><i class="fa-solid fa-book pe-2"></i>
                            List Pertanyaan
                        </a>
                        <ul id="posts" class="sidebar-dropdown list-unstyled collapse ms-2" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="admin.php?page=list_mahasiswa" class="sidebar-link">Kuesioner kepuasan Mahasiswa</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="admin.php?page=list_pembelajaran" class="sidebar-link">Kuesioner kepuasan Pembelajaran</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="admin.php?page=list_dosen" class="sidebar-link">Kuesioner kepuasan Dosen</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="admin.php?page=list_tendik" class="sidebar-link">Kuesioner kepuasan Tendik</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="admin.php?page=list_mitra" class="sidebar-link">Kuesioner kepuasan Mitra</a>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <!-- Hanya tampilkan item Tambah Akun untuk 'admin' -->
                    <?php if ($_SESSION['level'] === 'admin'): ?>
                        <li class="sidebar-item">
                            <a href="admin.php?page=tambah_akun" class="sidebar-link collapsed">
                                <i class="fa-solid fa-user-plus pe-2"></i>Tambah Akun User
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </aside>

        <div class="main">
            <nav class="navbar navbar-expand px-3 border-bottom">
                <button class="btn" id="sidebar-toggle" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-collapse navbar">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a href="#" data-bs-toggle="dropdown" class="nav-icon pe-md-0">
                                <img src="../assets/img/userpp.png" class="avatar img-fluid rounded" alt="">
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="../logout.php" class="dropdown-item" onclick="return confirm('Yakin akan logout?')">Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="content">
                <div class="container-fluid">
                    <div id="content">
                        
                        <?php
                        
                        switch ($page) {
                            case 'home':
                                include('home.php');
                                break;
                            case 'list_mitra':
                                include('list_pertanyaan/mitra.php');
                                break;
                            case 'list_dosen':
                                include('list_pertanyaan/dosen.php');
                                break;
                            case 'list_mahasiswa':
                                include('list_pertanyaan/mahasiswa.php');
                                break;
                            case 'list_pembelajaran':
                                include('list_pertanyaan/pembelajaran.php');
                                break;
                            case 'list_tendik':
                                include('list_pertanyaan/tendik.php');
                                break;
                            case 'laporan_dosen':
                                include('laporan_detail/dosen.php');
                                break;
                            case 'laporan_mitra':
                                include('laporan_detail/mitra.php');
                                break;
                            case 'laporan_mahasiswa':
                                include('laporan_detail/mahasiswa.php');
                                break;
                            case 'laporan_pembelajaran':
                                include('laporan_detail/pembelajaran.php');
                                break;
                            case 'laporan_tendik':
                                include('laporan_detail/tendik.php');
                                break;
                            case 'tambah_akun':
                                include('tambah_akun.php');
                                break;
                            case 'cetak_dosen':
                                include('laporan_detail/cetakdosen.php');
                                break;
                            case 'cetak_mitra':
                                include('laporan_detail/cetakmitra.php');
                                break;
                            case 'cetak_mahasiswa':
                                include('laporan_detail/cetakmahasiswa.php');
                                break;
                            case 'cetak_pembelajaran':
                                include('laporan_detail/cetakpembelajaran.php');
                                break;
                            case 'cetak_tendik':
                                include('laporan_detail/cetaktendik.php');
                                break;
                            default:
                                echo '<h3>Selamat datang di Dashboard!</h3>';
                                echo '<p>Pilih halaman untuk melihat konten lainnya.</p>';
                                break;
                        }
                        ?>
                    </div>
                </div>
            </main>

            <a href="#" class="theme-toggle">
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </a>
            <footer class="footer">
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>

</html>
