<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
<?php

$aksi=isset($_GET['aksi']) ? $_GET['aksi'] :'list';

switch ($aksi) {
   case 'tambah':
?>
<!-- star tambah -->

<div class="d-flex mt-5 ms-5">
  <div>
    <h2 class="text-orange">Tambah Akun User</h2>
  </div>
</div>

    <div class=" ms-5 mx-auto justify-content-center">
    <form action="" method="post">
    <div class="row mt-4">
  <div class="col-6">
    <input type="text" class="form-control radius" placeholder="nim/nip" name="a" required="">
  </div>
  </div>
    <div class="row mt-4">
    <div class="col-6">
    <input type="text" class="form-control radius" placeholder="password" name="b" required="">
  </div>
  </div>
    <div class="row mt-4">
    <div class="col-6">
                <select class="form-select custom-select" aria-label="Default select example" name="jabatan" required="">
                <option selected value="">-- pilih jabatan --</option>
                <option value="dosen">Dosen</option>
                <option value="tendik">Tendik</option>
                <option value="mahasiswa">Mahasiswa</option>
                
                </select>
                </div>
  </div>

    <button type="submit" class="btn btn-primary my-3" name="simpan" style="width: 100px;">Simpan</button>

<?php
    if(isset($_POST['simpan'])){
        $a=$_POST['a'];
        $b= md5($_POST['b']);
        $c=$_POST['jabatan'];
    
        include '../koneksi.php';

        if ($c == "mahasiswa") {
          $simpan=mysqli_query($koneksi,"SELECT * FROM user where nim = '$a' AND role = '$c'");
          if($simpan){
            // Cek apakah sudah ada data dengan kombinasi NIP dan role yang sama
            $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE nim='$a' AND role='$c'");
          if(mysqli_num_rows($cek) > 0){
            // Jika data sudah ada
            echo "<script>alert('Data dengan NIM sudah ada, Silahkan inputkan data lain')</script>";
        } else {
            // Jika data belum ada, lakukan insert data
            $simpan=mysqli_query($koneksi,"insert into user (nim, role, password) values('$a','$c','$b')");
            if($simpan){
                echo "<script>alert('Data Berhasil Disimpan')</script>";
                echo "<script>window.location='admin.php?page=tambah_akun'</script>";
            } else {
                echo "<script>alert('Terjadi kesalahan dalam menyimpan data')</script>";
            }
        }
        }

        } else {
          $simpan=mysqli_query($koneksi,"SELECT * FROM user where nip = '$a' AND role = '$c'");

        if($simpan){
        // Cek apakah sudah ada data dengan kombinasi NIP dan role yang sama
        $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE nip='$a' AND role='$c'");
        if(mysqli_num_rows($cek) > 0){
        // Jika data sudah ada
        echo "<script>alert('Data dengan NIP sudah ada, Silahkan inputkan data lain')</script>";
        } else {
        // Jika data belum ada, lakukan insert data
        $simpan=mysqli_query($koneksi,"insert into user (nip, role, password) values('$a','$c','$b')");
        if($simpan){
            echo "<script>alert('Data Berhasil Disimpan')</script>";
            echo "<script>window.location='admin.php?page=tambah_akun'</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan dalam menyimpan data')</script>";
        }
        }

        } else{
        echo "<script>alert('Data gagal disimpan')</script>";
        } 
        }
   
        
      }
?>



</form>
</div>
<!-- end tambah -->

<?php
   break;
   case 'list':
?>

<!-- star list -->
<h2 class="mt-5">Akun User</h2>
<a href="admin.php?page=tambah_akun&aksi=tambah" class="btn btn-primary text-white">Tambah Akun</a>

    <div class="mx-0 mt-3">
<table id="tabelmhs" class="table table-bordered table-striped mt-3">
  <thead>
    
<tr class="table-primary">
<th>No</th>
<th>NIM / NIP</th>
<th>Jabatan</th>
<th>aksi</th>
</tr>
</thead>
<tbody>
<?php
$no=1;
include '../koneksi.php';
$tampil=mysqli_query($koneksi,"SELECT CONCAT(IFNULL(nim, ''), IFNULL(nip, '')) as nomor_induk, role, id_user from user");
while ($data = mysqli_fetch_array($tampil)) :
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $data['nomor_induk'] ?></td>
<td><?= $data['role'] ?></td>
<td>
    <a href="admin.php?page=tambah_akun&aksi=edit&id_edit=<?= $data['id_user']?>" class="btn btn-warning">Edit</a>
    <a href="list_pertanyaan/proses_user.php?proses=delete&hapus=<?= $data['id_user']?>" class="btn btn-danger" onclick="return confirm('yakin akan menghapus data?')">Hapus</a>
    
</td>
</tr>
<?php endwhile; 
$no++;
?>
</tbody>
</table>
</div>

<div class="row mt-3 mb-5">
  <h5 for="userfile" class="form-label">Import data dengan media excel</h5>
  <p>Sebelum melakukan import data, harap gunakan format yang tertera pada template excel</p>
  <div class="col-md-8">

  <?php include ("../import.php");?>
    <form action="" method="post" enctype="multipart/form-data">
      <input class="form-control" type="file" name="filexls" >
  </div> <!-- Menutup col-md-8 -->

  <div class="col-md-4">
    <button type="submit" name="submit" class="btn btn-primary">Import</button>
    </form>
    <a href="https://drive.google.com/drive/folders/1SHGj5wjarDnH-Ek95Um1tyd8STHLw3W5?usp=sharing" class="btn btn-danger ms-2" target="_blank">Template Excel</a>
  </div>
</div>


<!-- end list -->

<?php
   break;
   case 'edit':
include '../koneksi.php';
$ambil=mysqli_query($koneksi,"SELECT CONCAT(IFNULL(nim, ''), IFNULL(nip, '')) as nomor_induk, role, id_user, password from user WHERE id_user = '$_GET[id_edit]'");
$data = mysqli_fetch_array($ambil);

$hash = $data['password'];
$hasttodecimal = hexdec($hash);
$jabatan = $data['role'];
?>
<!-- star edit -->



<div class="d-flex mt-5">
  <div>
    <h2 class="text-orange">Edit Akun</h2>
  </div>
</div>



    <div class="mx-auto justify-content-center">
    <form action="list_pertanyaan/proses_user.php?proses=edit" method="post">
    <div class="col">
    <input type="hidden" class="form-control radius" placeholder="id" name="a"
    value="<?= ($data['id_user'])?>" >
  </div>
    <div class="row mt-4">
  <div class="col-6">
    <input type="text" class="form-control radius" placeholder="pertanyaan" name="b" value="<?= ($data['nomor_induk'])?>" required="">
  </div>
  </div>
  <div class="row mt-4">
    <div class="col-6">
        <select class="form-select custom-select" aria-label="Default select example" name="c" required="">
            <option value="" <?php echo ($jabatan == '') ? 'selected' : ''; ?>>-- pilih jabatan --</option>
            <option value="dosen" <?php echo ($jabatan == 'dosen') ? 'selected' : ''; ?>>Dosen</option>
            <option value="tendik" <?php echo ($jabatan == 'tendik') ? 'selected' : ''; ?>>Tendik</option>
            <option value="mahasiswa" <?php echo ($jabatan == 'mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
        </select>
    </div>
</div>
<div class="row mt-4">
<div class="col-6">
    <input type="text" class="form-control radius" placeholder="ganti password" name="d" value="12345" required="">
  </div>
  </div>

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
<script>
new DataTable('#tabelmhs');
</script>
</body>
</html>