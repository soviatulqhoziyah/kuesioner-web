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

$sql = "SELECT umum, p3m FROM laporan_responden_mitra WHERE 
tahun = YEAR(NOW());";
$result = $koneksi->query($sql);

// Menyiapkan data dalam format JSON
$data = array();
$totals = array(
    'umum' => 0,
    'p3m' => 0
);
$count = array(
    'umum' => 0,
    'p3m' => 0
);

// Ambil data dan jumlahkan per kategori, hanya untuk nilai yang bukan null
while ($row = $result->fetch_assoc()) {
    // Periksa setiap kategori, jika tidak null, tambahkan ke total
    if (!is_null($row['umum'])) {
        $totals['umum'] += $row['umum'];
        $count['umum']++;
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
$data[] = $dividedTotals; // Menambahkan data kategori yang sudah dibagi

// Mengirimkan data JSON ke frontend
echo json_encode($data);

$koneksi->close();
?>
