<?php
include '../koneksi.php';

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    session_start();


    $total_nilai = 0;
    $id = $_SESSION['id_user']; 
    $prodi = intval($_POST['prodi']);
    $tingkat = $_POST['tingkat'];
    $kelas = $_POST['kelas'];
    $semester = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $nama_dosen = $_POST['nama_dosen'];
    $nama_matkul = $_POST['nama_matkul'];


// Cek jumlah jawaban yang sudah dimasukkan oleh user dengan memastikan hanya menghitung ID user yang unik
$query_check_limit = "SELECT COUNT(DISTINCT id_user) AS jumlah_jawaban, tahun_ajaran FROM jawaban_responden_pembelajaran WHERE id_user = ? AND tahun_ajaran = ?";
$stmt_check_limit = $koneksi->prepare($query_check_limit);
$stmt_check_limit->bind_param("is", $id, $tahun_ajaran);
$stmt_check_limit->execute();
$result_check_limit = $stmt_check_limit->get_result();
$row_limit = $result_check_limit->fetch_assoc();

// Membatasi jumlah jawaban hanya maksimal 20 kali
if ($row_limit['jumlah_jawaban'] >= 20) {

    echo "<script>alert('Anda sudah mengisi kuesioner sebanyak 20 kali. Tidak dapat mengisi lebih banyak lagi.');</script>";
    echo "<script>window.location='../kuesioner/kepuasan_pembelajaran.php';</script>";
    exit();
}




// Jika belum mencapai batas, lanjutkan proses pengisian
$stmt_check_limit->close();
// $stmt_check_email->close();


    // Cek apakah pertanyaan ada
    if (isset($_POST['pertanyaan'])) {
        
        // query untuk menyimpan jawaban responden
        $stmt = $koneksi->prepare("INSERT INTO jawaban_responden_pembelajaran (id_pertanyaan, nilai_bobot, id_user, tahun_ajaran, prodi, tingkat, semester, kelas, nama_dosen, nama_matakuliah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iiisisssss", $id_pertanyaan, $nilai, $id, $tahun_ajaran, $prodi, $tingkat, $semester, $kelas, $nama_dosen, $nama_matkul);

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
        function hitungTotalNilai($koneksi, $kategori, $prodi) {
            $total = 0; // Variabel untuk menyimpan total nilai
        
            // Menyiapkan query untuk mengambil id_pertanyaan berdasarkan kategori
            $queryPertanyaan = "SELECT id_pertanyaan FROM pertanyaan WHERE kriteria = ? AND role_pertanyaan = 'pembelajaran'";
            $stmtPertanyaan = $koneksi->prepare($queryPertanyaan);
            $stmtPertanyaan->bind_param('s', $kategori); // Menggunakan kategori untuk mengambil id_pertanyaan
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
        
            // Menyiapkan query untuk mengambil nilai_bobot berdasarkan id_pertanyaan yang didapatkan
            $placeholders = implode(',', array_fill(0, count($pertanyaanIds), '?'));
            $queryJawaban = "SELECT nilai_bobot FROM jawaban_responden_pembelajaran WHERE id_pertanyaan IN ($placeholders) AND prodi = ?";
        
            $stmtJawaban = $koneksi->prepare($queryJawaban);
        
            // Menyusun parameter untuk query
            $types = str_repeat('i', count($pertanyaanIds)) . 's';
            $params = array_merge($pertanyaanIds, [$prodi]);
        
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
        
        // Menghitung total nilai berdasarkan kategori dan prodi
        
        // Reliable
        $kategori_a = 'reliable';
        $total_a = hitungTotalNilai($koneksi, $kategori_a, $prodi);
        
        // Responsiveness
        $kategori_b = 'responsiveness';
        $total_b = hitungTotalNilai($koneksi, $kategori_b, $prodi);
        
        // Assurance
        $kategori_c = 'assurance';
        $total_c = hitungTotalNilai($koneksi, $kategori_c, $prodi);
        
        // Empathy
        $kategori_d = 'empaty';
        $total_d = hitungTotalNilai($koneksi, $kategori_d, $prodi);
        
        // Tangible
        $kategori_e = 'tangible';
        $total_e = hitungTotalNilai($koneksi, $kategori_e, $prodi);
        



        // Cek jumlah responden
        $sql_unique_email = "SELECT COUNT(DISTINCT CONCAT(id_user, '-', nama_dosen, '-', nama_matakuliah)) AS total_unique_email
        FROM jawaban_responden_pembelajaran
        WHERE prodi = ? AND tahun_ajaran = ?";
        $stmt_unique_email = $koneksi->prepare($sql_unique_email);
        $stmt_unique_email->bind_param("is", $prodi, $tahun_ajaran);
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
WHERE role_pertanyaan = 'pembelajaran' 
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
if ($kriteria == 'reliable') {
$rata_rata_a = $total_a / $pembagi;
} elseif ($kriteria == 'responsiveness') {
$rata_rata_b = $total_b / $pembagi;
} elseif ($kriteria == 'assurance') {
$rata_rata_c = $total_c / $pembagi;
} elseif ($kriteria == 'empaty') {
$rata_rata_d = $total_d / $pembagi;
} elseif ($kriteria == 'tangible') {
$rata_rata_e = $total_e / $pembagi;
}
}
} else {
// Jika tidak ada responden, set rata-rata ke 0
$rata_rata_a = 0;
$rata_rata_b = 0;
$rata_rata_c = 0;
$rata_rata_d = 0;
$rata_rata_e = 0;
}

        // Update laporan_responden_dosen
        $update_umum = $koneksi->prepare("UPDATE laporan_responden_pembelajaran SET jumlah_responden = ?, reliable = ?, responsiveness = ?, assurance = ?, empaty = ?, tangible = ? WHERE prodi = ? AND tahun_ajaran = ? AND semester = ?");
        $update_umum->bind_param("idddddiss", $counter_value, $rata_rata_a, $rata_rata_b, $rata_rata_c, $rata_rata_d, $rata_rata_e, $prodi, $tahun_ajaran, $semester);

        if ($update_umum->execute()) {
            echo "<script>window.location='../thankspage/pembelajaran.php';</script>";
        } else {
            echo "<p>Error: " . $update_umum->error . "</p>";
        }

        $update_umum->close();
    }
}

$koneksi->close();
?>