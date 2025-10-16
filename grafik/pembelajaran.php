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

$sql = "SELECT reliable, responsiveness, assurance, empaty, tangible 
FROM laporan_responden_pembelajaran 
WHERE tahun_ajaran = CONCAT(YEAR(NOW()), '-', YEAR(NOW()) + 1);
";
$result = $koneksi->query($sql);

// Menyiapkan data dalam format JSON
$data = array();
$totals = array(
    'reliable' => 0,
    'responsiveness' => 0,
    'assurance' => 0,
    'empaty' => 0,
    'tangible' => 0
);
$count = array(
    'reliable' => 0,
    'responsiveness' => 0,
    'assurance' => 0,
    'empaty' => 0,
    'tangible' => 0
);

// Ambil data dan jumlahkan per kategori, hanya untuk nilai yang bukan null
while ($row = $result->fetch_assoc()) {
    // Periksa setiap kategori, jika tidak null, tambahkan ke total
    if (!is_null($row['reliable'])) {
        $totals['reliable'] += $row['reliable'];
        $count['reliable']++;
    }

    if (!is_null($row['responsiveness'])) {
        $totals['responsiveness'] += $row['responsiveness'];
        $count['responsiveness']++;
    }

    if (!is_null($row['assurance'])) {
        $totals['assurance'] += $row['assurance'];
        $count['assurance']++;
    }

    if (!is_null($row['empaty'])) {
        $totals['empaty'] += $row['empaty'];
        $count['empaty']++;
    }

    if (!is_null($row['tangible'])) {
        $totals['tangible'] += $row['tangible'];
        $count['tangible']++;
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
