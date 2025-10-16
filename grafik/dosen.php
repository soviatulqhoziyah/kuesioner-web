<?php

header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pbl_database";

$koneksi = new mysqli($servername, $username, $password, $dbname);

if ($koneksi->connect_error) {
    die("Connection failed: " . $koneksi->connect_error);
}

$sql = "SELECT t_pamong_t_kelola, kerja_sama, mahasiswa, sdm, keuangan_sarpas, pendidikan, p3m FROM laporan_responden_dosen WHERE 
tahun = YEAR(NOW());";
$result = $koneksi->query($sql);

// Menyiapkan data dalam format JSON
$data = array();
$totals = array(
    't_pamong_t_kelola' => 0,
    'kerja_sama' => 0,
    'mahasiswa' => 0,
    'sdm' => 0,
    'keuangan_sarpas' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);
$count = array(
    't_pamong_t_kelola' => 0,
    'kerja_sama' => 0,
    'mahasiswa' => 0,
    'sdm' => 0,
    'keuangan_sarpas' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);

while ($row = $result->fetch_assoc()) {
    // Periksa setiap kategori, jika tidak null, tambahkan ke total
    if (!is_null($row['t_pamong_t_kelola'])) {
        $totals['t_pamong_t_kelola'] += $row['t_pamong_t_kelola'];
        $count['t_pamong_t_kelola']++;
    }

    if (!is_null($row['kerja_sama'])) {
        $totals['kerja_sama'] += $row['kerja_sama'];
        $count['kerja_sama']++;
    }

    if (!is_null($row['mahasiswa'])) {
        $totals['mahasiswa'] += $row['mahasiswa'];
        $count['mahasiswa']++;
    }

    if (!is_null($row['sdm'])) {
        $totals['sdm'] += $row['sdm'];
        $count['sdm']++;
    }

    if (!is_null($row['keuangan_sarpas'])) {
        $totals['keuangan_sarpas'] += $row['keuangan_sarpas'];
        $count['keuangan_sarpas']++;
    }

    if (!is_null($row['pendidikan'])) {
        $totals['pendidikan'] += $row['pendidikan'];
        $count['pendidikan']++;
    }

    if (!is_null($row['p3m'])) {
        $totals['p3m'] += $row['p3m'];
        $count['p3m']++;
    }
}

// Membagi total per kategori dengan jumlah nilai yang ada
$dividedTotals = array();
foreach ($totals as $category => $total) {
    if ($count[$category] > 0) {
        
        $dividedTotals[$category] = $total / $count[$category];
    } else {
        $dividedTotals[$category] = 0;
    }
}

// Siapkan data yang akan dikirimkan ke frontend
$data[] = $dividedTotals;

// Mengirimkan data JSON ke frontend
echo json_encode($data);

$koneksi->close();
?>
