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

$sql = "SELECT tata_pamong, kerja_sama, mahasiswa_baru, mahasiswa_layanan, mahasiswa_pustaka, mahasiswa_akademik, SDM, keusarpras, pendidikan, p3m FROM laporan_responden_mahasiswa WHERE 
tahun = YEAR(NOW());";
$result = $koneksi->query($sql);

// Menyiapkan data dalam format JSON
$data = array();
$totals = array(
    'tata_pamong' => 0,
    'kerja_sama' => 0,
    'mahasiswa_baru' => 0,
    'mahasiswa_layanan' => 0,
    'mahasiswa_pustaka' => 0,
    'mahasiswa_akademik' => 0,
    'SDM' => 0,
    'keusarpras' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);
$count = array(
    'tata_pamong' => 0,
    'kerja_sama' => 0,
    'mahasiswa_baru' => 0,
    'mahasiswa_layanan' => 0,
    'mahasiswa_pustaka' => 0,
    'mahasiswa_akademik' => 0,
    'SDM' => 0,
    'keusarpras' => 0,
    'pendidikan' => 0,
    'p3m' => 0
);

// Ambil data dan jumlahkan per kategori, hanya untuk nilai yang bukan null
while ($row = $result->fetch_assoc()) {
    // Periksa setiap kategori, jika tidak null, tambahkan ke total
    if (!is_null($row['tata_pamong'])) {
        $totals['tata_pamong'] += $row['tata_pamong'];
        $count['tata_pamong']++;
    }

    if (!is_null($row['kerja_sama'])) {
        $totals['kerja_sama'] += $row['kerja_sama'];
        $count['kerja_sama']++;
    }

    if (!is_null($row['mahasiswa_baru'])) {
        $totals['mahasiswa_baru'] += $row['mahasiswa_baru'];
        $count['mahasiswa_baru']++;
    }

    if (!is_null($row['mahasiswa_layanan'])) {
        $totals['mahasiswa_layanan'] += $row['mahasiswa_layanan'];
        $count['mahasiswa_layanan']++;
    }

    if (!is_null($row['mahasiswa_pustaka'])) {
        $totals['mahasiswa_pustaka'] += $row['mahasiswa_pustaka'];
        $count['mahasiswa_pustaka']++;
    }

    if (!is_null($row['mahasiswa_akademik'])) {
        $totals['mahasiswa_akademik'] += $row['mahasiswa_akademik'];
        $count['mahasiswa_akademik']++;
    }

    if (!is_null($row['SDM'])) {
        $totals['SDM'] += $row['SDM'];
        $count['SDM']++;
    }

    if (!is_null($row['keusarpras'])) {
        $totals['keusarpras'] += $row['keusarpras'];
        $count['keusarpras']++;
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
