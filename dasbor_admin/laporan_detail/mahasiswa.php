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

<h2 class="mt-5">Laporan Detail Kuesioner Mahasiswa</h2>
<div class="table-responsive">

<?php
include '../koneksi.php';

$sql = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'mahasiswa'";
$result = $koneksi->query($sql);


echo '<table id="tabelmhs" class="table table-bordered table-striped mt-3">';
echo '<thead><tr class="table-primary">';
echo '<th>No</th>';
echo '<th>prodi</th>';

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

// Query untuk mengambil data responden dosen
$tampil2 = mysqli_query($koneksi, "
    SELECT 
        j.id_user, 
        MAX(j.prodi) AS prodi, 
        u.nim,
        p.nama_prodi
    FROM 
        jawaban_responden_mahasiswa j
    JOIN 
        user u ON j.id_user = u.id_user
    JOIN 
        prodi p ON j.prodi = p.id_prodi
    GROUP BY 
        j.id_user, u.nim, p.nama_prodi
");

while ($data2 = mysqli_fetch_array($tampil2)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data2['nama_prodi'] ?></td>

<?php
// Menampilkan nilai bobot untuk setiap pertanyaan
$sql2 = "SELECT id_pertanyaan FROM pertanyaan WHERE role_pertanyaan = 'mahasiswa'";
$result2 = $koneksi->query($sql2);

if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $id_pertanyaan = $row['id_pertanyaan'];
        
        // Query untuk mendapatkan nilai_bobot berdasarkan id_user dan id_pertanyaan
        $tampil3 = mysqli_query($koneksi, "SELECT nilai_bobot FROM jawaban_responden_mahasiswa WHERE id_user = '{$data2['id_user']}' AND id_pertanyaan = '$id_pertanyaan'");

        if ($data3 = mysqli_fetch_array($tampil3)) {
            echo '<td>' . $data3['nilai_bobot'] . '</td>';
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/vfs_fonts.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelmhs').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                text: 'Copy',
                filename: 'Laporan Detail Kuesioner Kepuasan Mahasiswa'
            },
            {
                extend: 'excel',
                text: 'Excel',
                filename: 'Laporan Detail Kuesioner Kepuasan Mahasiswa'
            }
        ],
        searching: true,  
        paging: false,     
        info: false,
    });
});
</script>

</div>
</body>
</html>
