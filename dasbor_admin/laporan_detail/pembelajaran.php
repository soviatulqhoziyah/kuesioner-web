<?php

$aksi=isset($_GET['aksi']) ? $_GET['aksi'] : 'B';

switch ($aksi) {
   case 'A':
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" /> 
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
<!-- Dropdown Button -->

  <div class="dropdown mt-3">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
      Pilih Tabel
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
      <li><a class="dropdown-item" href="admin.php?page=laporan_pembelajaran&aksi=A">Pengolahan data spontan</a></li>
      <li><a class="dropdown-item" href="admin.php?page=laporan_pembelajaran&aksi=B">Laporan Detail Kuesioner Pembelajaran</a></li>
    </ul>
  </div>

<h2 class="mt-4">Pengolahan data spontan</h2>
<p>Gunakan fitur search untuk melakukan aksi(case sensitif)</p>
<div class="table-responsive">
<?php
include '../koneksi.php';

$sql = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'pembelajaran'";
$result = $koneksi->query($sql);


echo '<table id="tabelmhs" class="table table-bordered table-striped mt-3">';
echo '<thead><tr class="table-primary">';
echo '<th>No</th>';
echo '<th>prodi</th>';
echo '<th>lokal</th>';
echo '<th>semester</th>';
echo '<th>nama dosen</th>';
echo '<th>nama mata kuliah</th>';

if ($result->num_rows > 0) {
    $counter = 1;
    while($row = $result->fetch_assoc()) {

        echo '<th>' .  $counter++ . '</th>';
    }
} else {
    echo '<th>Tidak ada pertanyaan</th>';
}
echo '</tr></thead>';

$koneksi->close();
?>

<tbody>
<?php
$no = 1;
include '../koneksi.php';

// Query untuk mengambil data responden pembelajaran
$tampil2 = mysqli_query($koneksi, "
    SELECT 
    j.id_user, 
    tingkat, 
    semester, 
    nama_dosen, 
    nama_matakuliah, 
    kelas,
    j.prodi,  
    u.nim,
    p.nama_prodi
FROM 
    jawaban_responden_pembelajaran j
JOIN 
    user u ON j.id_user = u.id_user
JOIN 
    prodi p ON j.prodi = p.id_prodi
GROUP BY 
    j.id_user, tingkat, semester, nama_dosen, nama_matakuliah, kelas, j.prodi, u.nim, p.nama_prodi
ORDER BY 
    j.id_user;

");

while ($data2 = mysqli_fetch_array($tampil2)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data2['nama_prodi'] ?></td>
<td><?= $data2['tingkat'] . '' . $data2['kelas'] ?></td>
<td><?= $data2['semester'] ?></td>
<td><?= $data2['nama_dosen'] ?></td>
<td><?= $data2['nama_matakuliah'] ?></td>

<?php

$sql2 = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'pembelajaran'";
$result2 = $koneksi->query($sql2);

$totalBobot = 0;

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $id_pertanyaan = $row['id_pertanyaan'];
        
        // Query untuk mendapatkan nilai_bobot berdasarkan id_user dan id_pertanyaan
        $tampil3 = mysqli_query($koneksi, "SELECT nilai_bobot
            FROM jawaban_responden_pembelajaran
            WHERE id_user = '{$data2['id_user']}'
              AND id_pertanyaan = '$id_pertanyaan'
              AND nama_dosen = '{$data2['nama_dosen']}'
              AND nama_matakuliah = '{$data2['nama_matakuliah']}'
            LIMIT 1");

        if ($data3 = mysqli_fetch_array($tampil3)) {
            echo '<td>' . $data3['nilai_bobot'] . '</td>';
            $totalBobot += $data3['nilai_bobot']; 
        } else {
            echo '<td>-</td>';
        }
    }
}
?>

</tr>
<?php endwhile; ?>
</tbody>

<tfoot>
<tr class="table-primary">
    <th colspan="7">Nilai Akhir</th>
    <th id="footer-total">0</th>
</tr>
</tfoot>

</table>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.excel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script>


<script>
$(document).ready(function() {
    var table = $('#tabelmhs').DataTable({
        
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            var total = 0;
            var totalRows = 0;
            var totalPertanyaan = api.columns().header().length - 6;  // Menghitung jumlah pertanyaan (kolom minus 1 untuk kolom total bobot)

            if (api.search() !== '') {
                totalRows = api.rows({ search: 'applied' }).count();
                api.rows({ search: 'applied' }).every(function() {
                    var rowData = this.data();
                    var rowTotal = 0;
                    for (var i = 6; i < rowData.length; i++) {  // Mulai dari kolom pertama pertanyaan
                        var cellValue = rowData[i];
                        if (!isNaN(cellValue) && cellValue !== "-") {
                            rowTotal += parseFloat(cellValue);
                        }
                    }
                    total += rowTotal;
                });

                var pembagi = totalRows * totalPertanyaan * 4;
                var totalAkhir = pembagi > 0 ? total / pembagi : 0;
                var kategori = totalAkhir <= 0.25 ? "Kurang" : (totalAkhir <= 0.5 ? "Cukup" : (totalAkhir <= 0.75 ? "Baik" : "Sangat Baik"));
                $('#footer-total').html(totalAkhir.toFixed(4) + " (" + kategori + ")");
            } else {
                $('#footer-total').html('0');
            }
        },
        searching: true,  
        paging: false,     
        info: false
    });
});
</script>
</div>













<?php
   break;
   case 'B':
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" /> 
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
<!-- Dropdown Button -->

  <div class="dropdown mt-3 mb-5">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
      Pilih Tabel
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
    <li><a class="dropdown-item" href="admin.php?page=laporan_pembelajaran&aksi=A">Pengolahan data spontan</a></li>
    <li><a class="dropdown-item" href="admin.php?page=laporan_pembelajaran&aksi=B">Laporan Detail Kuesioner Pembelajaran</a></li>
    </ul>
  </div>
<h2 class="mt-4">Laporan Detail Kuesioner Pembelajaran</h2>
<div class="table-responsive">
<?php
include '../koneksi.php';

$sql = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'pembelajaran'";
$result = $koneksi->query($sql);

echo '<table id="tabelmhs" class="table table-bordered table-striped mt-3">';
echo '<thead><tr class="table-primary">';
echo '<th>No</th>';
echo '<th>prodi</th>';
echo '<th>lokal</th>';
echo '<th>semester</th>';
echo '<th>nama dosen</th>';
echo '<th>nama mata kuliah</th>';


if ($result->num_rows > 0) {
    $counter = 1;
    while($row = $result->fetch_assoc()) {
       
        echo '<th>' .  $counter++ . '</th>';
    }
} else {
    echo '<th>Tidak ada pertanyaan</th>';
}
echo '</tr></thead>';

$koneksi->close();
?>

<tbody>
<?php
$no = 1;
include '../koneksi.php';

// Query untuk mengambil data responden pembelajaran
$tampil2 = mysqli_query($koneksi, "
    SELECT 
    j.id_user,
    j.id_pertanyaan, 
    tingkat, 
    semester, 
    nama_dosen, 
    nama_matakuliah, 
    kelas,
    j.prodi,  
    u.nim,
    p.nama_prodi
FROM 
    jawaban_responden_pembelajaran j
JOIN 
    user u ON j.id_user = u.id_user
JOIN 
    prodi p ON j.prodi = p.id_prodi
GROUP BY 
    j.id_user, tingkat, semester, nama_dosen, nama_matakuliah, kelas, j.prodi, u.nim, p.nama_prodi
ORDER BY 
    j.id_user;

");

while ($data2 = mysqli_fetch_array($tampil2)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data2['nama_prodi'] ?></td>
<td><?= $data2['tingkat'] . '' . $data2['kelas'] ?></td>
<td><?= $data2['semester'] ?></td>
<td><?= $data2['nama_dosen'] ?></td>
<td><?= $data2['nama_matakuliah'] ?></td>

<?php
$sql2 = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'pembelajaran'";
$result2 = $koneksi->query($sql2);

$totalBobot = 0;

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $id_pertanyaan = $row['id_pertanyaan'];
        
        // Query untuk mendapatkan nilai_bobot berdasarkan id_user dan id_pertanyaan
        $tampil3 = mysqli_query($koneksi, "SELECT nilai_bobot
            FROM jawaban_responden_pembelajaran
            WHERE id_user = '{$data2['id_user']}'
              AND id_pertanyaan = '$id_pertanyaan'
              AND nama_dosen = '{$data2['nama_dosen']}'
              AND nama_matakuliah = '{$data2['nama_matakuliah']}'
            LIMIT 1");

        if ($data3 = mysqli_fetch_array($tampil3)) {
            echo '<td>' . $data3['nilai_bobot'] . '</td>';
            $totalBobot += $data3['nilai_bobot'];
        } else {
            echo '<td>-</td>';
        }
    }
}
?>

</tr>
<?php endwhile; ?>
</tbody>

</table>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.excel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script>


<script>
$(document).ready(function() {
    var table = $('#tabelmhs').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                text: 'Copy',
                filename: 'Laporan Detail Kuesioner Kepuasan Pembelajaran'
            },
            {
                extend: 'excel',
                text: 'Excel',
                filename: 'Laporan Detail Kuesioner Kepuasan Pembelajaran',
                exportOptions: {
                    modifier: {
                        page: 'current'
                    }
                }
            }
        ],
        searching: true,  
        paging: false,     
        info: false
    });
});
</script>
</div>

<?php
   break;
   }
?>
</body>
</html>
