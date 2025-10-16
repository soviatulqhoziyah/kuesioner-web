<?php
include '../koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    session_start();


    $total_nilai = 0;
    $id = $_SESSION['id_user']; 
    $nama_unit = $_POST['nama_unit'];
    $rentang_usia = $_POST['rentang_usia'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $lama_mengabdi = $_POST['lama_mengabdi'];
    $tendik = $_POST['tendik'];
    $tahun = $_POST['tahun'];

    // Cek apakah user sudah terdaftar
    $query_check_email = "SELECT COUNT(*) AS id_usernya FROM jawaban_responden_tendik WHERE id_user = ? AND tahun = ?";
    $stmt_check_email = $koneksi->prepare($query_check_email);
    $stmt_check_email->bind_param("is", $id, $tahun);
    $stmt_check_email->execute();
    $result_check_email = $stmt_check_email->get_result();
    $row = $result_check_email->fetch_assoc();

    if ($row['id_usernya'] > 0) {
        // email sudah ada
        echo "<script>alert('id sudah terdaftar. Harap gunakan id yang berbeda.');</script>";
        echo "<script>window.location='../kuesioner/kepuasan_tendik.php';</script>";  // Redirect ke halaman utama
        exit();
    }

    $stmt_check_email->close();

    // Cek apakah pertanyaan ada
    if (isset($_POST['pertanyaan'])) {
        
        // query untuk menyimpan jawaban responden
        $stmt = $koneksi->prepare("INSERT INTO jawaban_responden_tendik(id_pertanyaan, nilai_bobot, id_user, tahun, tenaga_kependidikan, jenis_kelamin, rentang_usia, lama_mengabdi, nama_unit_kerja) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iiissssss", $id_pertanyaan, $nilai, $id, $tahun, $tendik, $jenis_kelamin, $rentang_usia, $lama_mengabdi, $nama_unit);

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
        function hitungTotalNilai($koneksi, $kategori, $tendik) {
            $total = 0; // Variabel untuk menyimpan total nilai
        
            // Menyiapkan query untuk mengambil id_pertanyaan berdasarkan kategori
            $queryPertanyaan = "SELECT id_pertanyaan FROM pertanyaan WHERE kriteria = ? AND role_pertanyaan = 'tendik'";
            $stmtPertanyaan = $koneksi->prepare($queryPertanyaan);
            $stmtPertanyaan->bind_param('s', $kategori);
            $stmtPertanyaan->execute();
            $resultPertanyaan = $stmtPertanyaan->get_result();
        
            // Membuat array untuk menyimpan id_pertanyaan
            $pertanyaanIds = [];
            while ($row = $resultPertanyaan->fetch_assoc()) {
                $pertanyaanIds[] = $row['id_pertanyaan'];
            }
        
            // Jika tidak ada pertanyaan yang ditemukan, kembalikan total 0
            if (empty($pertanyaanIds)) {
                return $total;
            }
        
            // Menyiapkan query untuk mengambil nilai_bobot berdasarkan beberapa id_pertanyaan sekaligus
            // Membuat placeholder "?" untuk id_pertanyaan dalam query IN()
            $placeholders = implode(',', array_fill(0, count($pertanyaanIds), '?'));
        
            // Membuat query dengan placeholder yang sesuai
            $queryJawaban = "SELECT nilai_bobot FROM jawaban_responden_tendik WHERE id_pertanyaan IN ($placeholders) AND tenaga_kependidikan = ?";
        
            $stmtJawaban = $koneksi->prepare($queryJawaban);
        
            // Menyusun parameter untuk query
            // Parameter untuk id_pertanyaan adalah integer (i), dan untuk tenaga_kependidikan adalah string (s)
            $types = str_repeat('i', count($pertanyaanIds)) . 's';
            $params = array_merge($pertanyaanIds, [$tendik]);
        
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
        
        // Pastikan $koneksi dan $tendik sudah terdefinisi dengan benar
        $tendik = $tendik; // Gantilah dengan nama tendik yang sesuai
        
        // Menghitung total nilai berdasarkan kategori dan tendik
        $total_a = hitungTotalNilai($koneksi, 'tata_pamong_tata_kelola', $tendik); // kategori 'tata pamong, tata kelola'
        $total_b = hitungTotalNilai($koneksi, 'mahasiswa', $tendik); // kategori 'mahasiswa'
        $total_c = hitungTotalNilai($koneksi, 'sdm', $tendik); // kategori 'sdm'
        $total_d = hitungTotalNilai($koneksi, 'keuanan_sarpras', $tendik); // kategori 'keuangan_sarpas'
        $total_e = hitungTotalNilai($koneksi, 'pendidikan', $tendik); // kategori 'pendidikan'
        $total_f = hitungTotalNilai($koneksi, 'p3m', $tendik); // kategori 'p3m'
        
        


        
        // Cek jumlah responden
        $sql_unique_email = "SELECT COUNT(DISTINCT id_user) AS total_unique_email FROM jawaban_responden_tendik WHERE tenaga_kependidikan = ? AND tahun = ?";
        $stmt_unique_email = $koneksi->prepare($sql_unique_email);
        $stmt_unique_email->bind_param("ss", $tendik, $tahun);
        $stmt_unique_email->execute();
        $result_unique_email = $stmt_unique_email->get_result();

        // Mendapatkan jumlah id unik
        $counter_value = 0;
        if ($result_unique_email->num_rows > 0) {
            $row_unique_email = $result_unique_email->fetch_assoc();
            $counter_value = $row_unique_email['total_unique_email']; // Jumlah id unik
        }

// Ambil jumlah pertanyaan dan bobot per kriteria
$query_kriteria = "SELECT kriteria, COUNT(id_pertanyaan) AS jumlah_pertanyaan 
FROM pertanyaan 
WHERE role_pertanyaan = 'tendik' 
GROUP BY kriteria";
$stmt_kriteria = $koneksi->prepare($query_kriteria);
$stmt_kriteria->execute();
$result_kriteria = $stmt_kriteria->get_result();

// Perhitungan rata-rata berdasarkan kriteria
if ($counter_value > 0) {
while ($row = $result_kriteria->fetch_assoc()) {
$kriteria = $row['kriteria'];
$jumlah_pertanyaan = $row['jumlah_pertanyaan'];

// Pembagi: counter_value * jumlah_pertanyaan * 4 (Asumsi bobot per pertanyaan adalah 4)
$pembagi = $counter_value * $jumlah_pertanyaan * 4;

// Hitung rata-rata untuk masing-masing kategori berdasarkan kriteria
if ($kriteria == 'tata_pamong_tata_kelola') {
$rata_rata_a = $total_a / $pembagi;
} elseif ($kriteria == 'mahasiswa') {
$rata_rata_b = $total_b / $pembagi;
} elseif ($kriteria == 'sdm') {
$rata_rata_c = $total_c / $pembagi;
} elseif ($kriteria == 'keuanan_sarpras') {
$rata_rata_d = $total_d / $pembagi;
} elseif ($kriteria == 'pendidikan') {
$rata_rata_e = $total_e / $pembagi;
} elseif ($kriteria == 'p3m') {
$rata_rata_f = $total_f / $pembagi;
}
}
} else {
// Jika tidak ada responden, set rata-rata ke 0
$rata_rata_a = 0;
$rata_rata_b = 0;
$rata_rata_c = 0;
$rata_rata_d = 0;
$rata_rata_e = 0;
$rata_rata_f = 0;
}


        // Update laporan_responden_dosen
        $update_umum = $koneksi->prepare("UPDATE laporan_responden_tendik SET jumlah_responden = ?, tata_pamong_tata_kelola = ?, mahasiswa = ?, sdm = ?, keuangan_sarpras = ?, pendidikan = ?, p3m = ? WHERE tenaga_pendidik = ? AND tahun = ?");
        $update_umum->bind_param("iddddddss", $counter_value, $rata_rata_a, $rata_rata_b, $rata_rata_c, $rata_rata_d, $rata_rata_e, $rata_rata_f, $tendik, $tahun);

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


