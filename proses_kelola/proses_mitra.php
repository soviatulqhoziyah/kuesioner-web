<?php
include '../koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $total_nilai = 0;
    $tahun = $_POST['tahun'];
    $email = $_POST['email'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $alamat_perusahaan = $_POST['alamat_perusahaan'];
    $kota = $_POST['kota'];
    $negara = $_POST['negara'];
    $jurusan = $_POST['jurusan'];
    $prodi = intval($_POST['prodi']);
    $bidang = $_POST['bidang'];
    $a = "umum";
    $b = "mitra";
    $c = "p3m";

    // Cek apakah email sudah terdaftar
    $query_check_email = "SELECT COUNT(*) AS email_count FROM jawaban_responden_mitra WHERE email = ? AND tahun = ?";
    $stmt_check_email = $koneksi->prepare($query_check_email);
    $stmt_check_email->bind_param("ss", $email, $tahun);
    $stmt_check_email->execute();
    $result_check_email = $stmt_check_email->get_result();
    $row = $result_check_email->fetch_assoc();

    if ($row['email_count'] > 0) {

        // email sudah digunakan
        echo "<script>alert('Email sudah terdaftar. Harap gunakan email yang berbeda.');</script>";
        echo "<script>window.location='../kuesioner/kepuasan_mitra.php';</script>";  // Redirect ke halaman utama atau form
        exit();
    }

    $stmt_check_email->close();

    // Cek apakah pertanyaan ada
    if (isset($_POST['pertanyaan'])) {
        
        // query untuk menyimpan jawaban responden
        $stmt = $koneksi->prepare("INSERT INTO jawaban_responden_mitra (id_pertanyaan, nilai_bobot, email, tahun, nama_perusahaan, alamat_perusahaan, kota, negara, jurusan_kerja_sama, prodi_kerja_sama, bidang_kerja_sama) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iisssssssis", $id_pertanyaan, $nilai, $email, $tahun, $nama_perusahaan, $alamat_perusahaan, $kota, $negara, $jurusan, $prodi, $bidang);

        // Proses setiap pertanyaan yang dipilih
        foreach ($_POST['pertanyaan'] as $pertanyaan) {
            $id_pertanyaan = $pertanyaan['id_pertanyaan'];
            $nilai = (int) $pertanyaan['nilai'];

            // Menyimpan jawaban ke dalam database
            if ($stmt->execute()) {
                $total_nilai += $nilai;
            } else {
                echo "<p>Error: " . $stmt->error . "</p>";
            }
        }

        $stmt->close();

        // Fungsi untuk menghitung total nilai berdasarkan ID pertanyaan
        function hitungTotalNilai($koneksi, $kategori, $bidang) {
            $total = 0; // Variabel untuk menyimpan total nilai
        
            // Menyiapkan query untuk mengambil id_pertanyaan berdasarkan kategori
            $queryPertanyaan = "SELECT id_pertanyaan FROM pertanyaan WHERE kriteria = ? AND role_pertanyaan = 'mitra'";
            $stmtPertanyaan = $koneksi->prepare($queryPertanyaan);
            $stmtPertanyaan->bind_param('s', $kategori);
            $stmtPertanyaan->execute();
            $resultPertanyaan = $stmtPertanyaan->get_result();
        
            // Membuat array untuk menyimpan id_pertanyaan
            $pertanyaanIds = [];
            while ($row = $resultPertanyaan->fetch_assoc()) {
                $pertanyaanIds[] = $row['id_pertanyaan'];
            }
        
            // Menyiapkan query untuk mengambil nilai_bobot berdasarkan id_pertanyaan dan bidang_kerja_sama
            $queryJawaban = "SELECT nilai_bobot FROM jawaban_responden_mitra WHERE id_pertanyaan IN (" . implode(',', array_fill(0, count($pertanyaanIds), '?')) . ") AND bidang_kerja_sama = ?";
            $stmtJawaban = $koneksi->prepare($queryJawaban);
        
            // Menyusun parameter untuk query
            $types = str_repeat('i', count($pertanyaanIds)) . 's';
            $params = array_merge($pertanyaanIds, [$bidang]);
        
            // Bind parameter dan eksekusi
            $stmtJawaban->bind_param($types, ...$params);
            $stmtJawaban->execute();
        
            // Ambil hasil query jawaban
            $resultJawaban = $stmtJawaban->get_result();
        
            // Hitung total nilai_bobot
            while ($row = $resultJawaban->fetch_assoc()) {
                $total += $row['nilai_bobot'];
            }
        
            // Menutup statement
            $stmtPertanyaan->close();
            $stmtJawaban->close();
        
            return $total;
        }
        
        // Menghitung total nilai berdasarkan kategori dan bidang
        $bidang = $bidang; // Bidang kerja sama yang sesuai
        $total_umum = hitungTotalNilai($koneksi, 'umum', $bidang); // kategori 'umum'
        $total_p3m = hitungTotalNilai($koneksi, 'p3m', $bidang); // kategori 'p3m'
        



        // Cek jumlah responden
        $sql_unique_email = "SELECT COUNT(DISTINCT email) AS total_unique_email FROM jawaban_responden_mitra WHERE bidang_kerja_sama = ? AND tahun = ?";
        $stmt_unique_email = $koneksi->prepare($sql_unique_email);
        $stmt_unique_email->bind_param("ss", $bidang, $tahun);
        $stmt_unique_email->execute();
        $result_unique_email = $stmt_unique_email->get_result();

        // Mendapatkan jumlah email unik
        $counter_value = 0;
        if ($result_unique_email->num_rows > 0) {
            $row_unique_email = $result_unique_email->fetch_assoc();
            $counter_value = $row_unique_email['total_unique_email']; // Jumlah email unik
        }

    // Ambil jumlah pertanyaan dan bobot per kriteria
    $query_kriteria = "SELECT kriteria, COUNT(id_pertanyaan) AS jumlah_pertanyaan 
                       FROM pertanyaan 
                       WHERE role_pertanyaan = 'mitra' 
                       GROUP BY kriteria";
    $stmt_kriteria = $koneksi->prepare($query_kriteria);
    $stmt_kriteria->execute();
    $result_kriteria = $stmt_kriteria->get_result();

    // Perhitungan rata-rata berdasarkan kriteria
    if ($counter_value > 0) {
        while ($row = $result_kriteria->fetch_assoc()) {
            $kriteria = $row['kriteria'];
            $jumlah_pertanyaan = $row['jumlah_pertanyaan'];

            // Pembagi: counter_value * jumlah_pertanyaan * bobot_per_pertanyaan
            $pembagi = $counter_value * $jumlah_pertanyaan * 4;

            // Hitung rata-rata untuk masing-masing kategori
            if ($kriteria == 'umum') {
                $rata_rata_umum = $total_umum / $pembagi;
            } elseif ($kriteria == 'p3m') {
                $rata_rata_p3m = $total_p3m / $pembagi;
            }
        }
        } else {
        $rata_rata_umum = 0;
        $rata_rata_p3m = 0;
        }

        // Update laporan_responden_mitra
        $update_umum = $koneksi->prepare("UPDATE laporan_responden_mitra SET jumlah_responden = ?, umum = ?, p3m = ? WHERE bidang_kerja_sama = ? AND tahun =? ");
        $update_umum->bind_param("iddss", $counter_value, $rata_rata_umum, $rata_rata_p3m, $bidang, $tahun);

        if ($update_umum->execute()) {
            echo "<script>window.location='../thankspage/submitted.php';</script>";
        } else {
            echo "<p>Error: " . $update_umum->error . "</p>";
        }

        $update_umum->close();
    }
}

$koneksi->close();
?>
