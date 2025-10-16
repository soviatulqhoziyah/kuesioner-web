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

<?php

$aksi=isset($_GET['aksi']) ? $_GET['aksi'] : 'list';

switch ($aksi) {
   case 'list':
?>

<!-- list mhs -->
<h2 class="mt-5">List Pertanyaan Kuesioner Mahasiswa</h2>
    <a href="admin.php?page=list_mahasiswa&aksi=tambah" class="btn btn-primary text-white">Tambah Pertanyaan</a>
    
    <div class="mx-0 mt-3">
<table id="tabelmhs" class="table table-bordered table-striped mt-3">
  <thead>
    
<tr class="table-primary">
<th>No</th>
<th>Pertanyaan</th>
<th>Kriteria</th>
<th>aksi</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
include '../koneksi.php';
$tampil=mysqli_query($koneksi,"SELECT * FROM pertanyaan WHERE role_pertanyaan = 'mahasiswa'");

while ($data = mysqli_fetch_array($tampil)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data['pertanyaan'] ?></td>
<td><?= $data['kriteria'] ?></td>
<td>
    <a href="admin.php?page=list_mahasiswa&aksi=edit&id_edit=<?= $data['id_pertanyaan']?>" class="btn btn-warning">Edit</a>
    <a href="list_pertanyaan/proses_mahasiswa.php?proses=delete&hapus=<?= $data['id_pertanyaan']?>" class="btn btn-danger" onclick="return confirm('yakin akan menghapus data?')">Hapus</a>
    
</td>
</tr>
<?php endwhile; 
$no++;
?>
</tbody>
</table>
</div>

<!-- end list -->

<?php
   break;
   case 'tambah':
?>

<!-- star tambah -->

<div class="d-flex mt-5">
  <div>
    <h2 class="text-orange">Tambah Pertanyaan mahasiswa</h2>
  </div>
</div>



    <div class="mx-auto justify-content-center">
    <form action="list_pertanyaan/proses_mahasiswa.php?proses=insert" method="post">
    <div class="row mt-4">
  <div class="col-6">
    <input type="text" class="form-control radius" placeholder="pertanyaan" name="a">
  </div>
  </div>
  <?php
// Koneksi ke database
include '../koneksi.php';

// Query untuk mengambil data dari tabel pertanyaan
$query = "SELECT * FROM pertanyaan where role_pertanyaan='mahasiswa' GROUP BY kriteria"; // Sesuaikan dengan nama kolom tabel pertanyaan
$result = mysqli_query($koneksi, $query);
?>

<div class="row mt-4">
    <div class="col-6">
        <!-- Dropdown Kriteria -->
        <select class="form-control radius" name="b">
            <option value="" disabled selected>Pilih Kriteria</option>
            <?php
            // Cek jika data ada
            if (mysqli_num_rows($result) > 0) {
                // Loop untuk menampilkan data dalam dropdown
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['kriteria'] . "'>" . $row['kriteria'] . "</option>";
                }
            } else {
                echo "<option value='' disabled>Tidak ada data</option>";
            }
            ?>
        </select>
    </div>
</div>

<?php
// Tutup koneksi database
mysqli_close($koneksi);
?>

    <button type="submit" class="btn btn-primary my-3" name="simpan" style="width: 100px;">Simpan</button>

</form>
</div>

<!-- end tambah -->


<?php
   break;
   case 'edit':
include '../koneksi.php';
$ambil=mysqli_query($koneksi,"SELECT * FROM pertanyaan WHERE id_pertanyaan = '$_GET[id_edit]' AND role_pertanyaan = 'mahasiswa'");
$data = mysqli_fetch_array($ambil);
?>
<!-- star edit -->


<div class="d-flex mt-5">
  <div>
    <h2 class="text-orange">Edit Pertanyaan Mahasiswa</h2>
  </div>
</div>



    <div class="mx-auto justify-content-center">
    <form action="list_pertanyaan/proses_mahasiswa.php?proses=edit" method="post">
    <div class="col">
    <input type="hidden" class="form-control radius" placeholder="id" name="a"
    value="<?= ($data['id_pertanyaan'])?>">
  </div>
    <div class="row mt-4">
  <div class="col-6">
    <input type="text" class="form-control radius" placeholder="pertanyaan" name="b" value="<?= ($data['pertanyaan'])?>">
  </div>
  </div>
  <?php

include '../koneksi.php';
$id_pertanyaan = $_GET['id_edit'];
$query = "SELECT * FROM pertanyaan WHERE id_pertanyaan = '$id_pertanyaan'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

$query_kriteria = "SELECT * FROM pertanyaan where role_pertanyaan = 'mahasiswa' GROUP BY kriteria";
$result_kriteria = mysqli_query($koneksi, $query_kriteria);
?>

<div class="row mt-4">
    <div class="col-6">
        <!-- Dropdown kriteria -->
        <select class="form-control radius" name="c">
            <option value="" disabled selected>Pilih Kriteria</option>
            <?php

            if (mysqli_num_rows($result_kriteria) > 0) {
                
                while ($row = mysqli_fetch_assoc($result_kriteria)) {
                    
                    $selected = ($row['kriteria'] == $data['kriteria']) ? "selected" : "";
                    echo "<option value='" . $row['kriteria'] . "' $selected>" . $row['kriteria'] . "</option>";
                }
            } else {
                echo "<option value='' disabled>Tidak ada data</option>";
            }
            ?>
        </select>
    </div>
</div>

<?php
mysqli_close($koneksi);
?>


    <button type="submit" class="btn btn-primary my-3" name="simpan" style="width: 100px;">Update</button>

</form>
</div>


<!-- end edit -->

<?php
   break;
   
   }
   ?>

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
  new DataTable('#tabelmmm', {
    layout: {
        topStart: {
            buttons: [
        {
          extend: 'copy',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        }, 
        {
          extend: 'excel',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        },
        {
          extend: 'pdf',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        }, 
        {
          extend: 'print',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        }
            ]
        }
    }
});

  new DataTable('#tabelprodi');
  new DataTable('#tabeldosen', {
    layout: {
        topStart: {
            buttons: [
                'copy', 
        {
          extend: 'excel',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        },
        {
          extend: 'pdf',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        }, 
        {
          extend: 'print',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7]
          }
        }
            ]
        }
    }
});
  new DataTable('#tabelmk');
</script>
</body>
</html>