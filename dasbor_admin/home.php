<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APP MI-Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

<!-- list mhs -->
<h2 class="mt-5">Kontak dan Pesan</h2>
    
<div class="mx-0 mt-3">
<table id="tabelmhs" class="table table-bordered table-striped mt-3">
  <thead>
    
<tr class="table-primary">
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Subject</th>
<th>Pesan</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
include '../koneksi.php';
$tampil=mysqli_query($koneksi,"SELECT * FROM kontak_dan_pesan");

while ($data = mysqli_fetch_array($tampil)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data['nama'] ?></td>
<td><?= $data['email'] ?></td>
<td><?= $data['subject'] ?></td>
<td><?= $data['pesan'] ?></td>
</tr>
<?php endwhile; 
$no++;
?>
</tbody>
</table>
</div>

<!-- end list -->

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>


<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/vfs_fonts.min.js"></script>
<script>
  new DataTable('#tabelmhs');
</script>
</body>
</html>