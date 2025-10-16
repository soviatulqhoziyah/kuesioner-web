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

$sql = "SELECT tata_pamong_tata_kelola, mahasiswa, sdm, keuangan_sarpras, pendidikan, p3m FROM laporan_responden_tendik WHERE 
tahun = YEAR(NOW());";
$result = $koneksi->query($sql);

// Menyiapkan data dalam format JSON
$data = array();
$totals = array(
    'tata_pamong_tata_kelola' => 0,
    'mahasiswa' => 0,
    'sdm' => 0,
    'keuangan_sarpras' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);
$count = array(
    'tata_pamong_tata_kelola' => 0,
    'mahasiswa' => 0,
    'sdm' => 0,
    'keuangan_sarpras' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);

// Ambil data dan jumlahkan per kategori, hanya untuk nilai yang bukan null
while ($row = $result->fetch_assoc()) {
    // Periksa setiap kategori, jika tidak null, tambahkan ke total
    if (!is_null($row['tata_pamong_tata_kelola'])) {
        $totals['tata_pamong_tata_kelola'] += $row['tata_pamong_tata_kelola'];
        $count['tata_pamong_tata_kelola']++;
    }

    if (!is_null($row['mahasiswa'])) {
        $totals['mahasiswa'] += $row['mahasiswa'];
        $count['mahasiswa']++;
    }

    if (!is_null($row['sdm'])) {
        $totals['sdm'] += $row['sdm'];
        $count['sdm']++;
    }

    if (!is_null($row['keuangan_sarpras'])) {
        $totals['keuangan_sarpras'] += $row['keuangan_sarpras'];
        $count['keuangan_sarpras']++;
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
        // Hanya bagi jika ada nilai (tidak 0)
        $dividedTotals[$category] = $total / $count[$category];  // Membagi total per kategori dengan jumlah nilai yang ada
    } else {
        // Jika tidak ada nilai (semua null), maka tetap 0
        $dividedTotals[$category] = 0;
    }
}

// Siapkan data yang akan dikirimkan ke frontend
$data[] = $dividedTotals;

// Mengirimkan data JSON ke frontend
echo json_encode($data);

$koneksi->close();
?>
