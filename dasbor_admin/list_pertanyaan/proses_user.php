<?php
if ($_GET['proses']=='edit') {

    if(isset($_POST['simpan'])){
    $b=$_POST['b'];
    $c=$_POST['c'];
    $d=md5($_POST['d']);
    $koneksi=mysqli_connect('localhost','root','','pbl_database');
    if ($c == "mahasiswa") {
        $simpan=mysqli_query($koneksi,"SELECT * FROM user where nim = '$b' AND role = '$c'");
        if($simpan){
              // Jika data belum ada, lakukan insert data
              $simpan=mysqli_query($koneksi,"UPDATE user set nip='', nim='$b', role='$c', password='$d' WHERE id_user= '$_POST[a]'");
              if($simpan){
                  echo "<script>alert('Data Berhasil Disimpan')</script>";
                  echo "<script>window.location='../admin.php?page=tambah_akun'</script>";
              } else {
                  echo "<script>alert('Terjadi kesalahan dalam menyimpan data')</script>";
                  echo "<script>window.location='../admin.php?page=tambah_akun&aksi=edit''</script>";
              }
          } else{
          echo "<script>alert('Data gagal disimpan')</script>";
          echo "<script>window.location='../admin.php?page=tambah_akun&aksi=edit''</script>";
          }
      } else {
        
        $simpan=mysqli_query($koneksi,"SELECT * FROM user where nip = '$b' AND role = '$c'");
        if($simpan){
              // Jika data belum ada, lakukan insert data
              $simpan=mysqli_query($koneksi,"UPDATE user set nip='$b', nim='', role='$c', password='$d' WHERE id_user= '$_POST[a]'");
              if($simpan){
                  echo "<script>alert('Data Berhasil Disimpan')</script>";
                  echo "<script>window.location='../admin.php?page=tambah_akun'</script>";
              } else {
                  echo "<script>alert('Terjadi kesalahan dalam menyimpan data')</script>";
                  echo "<script>window.location='../admin.php?page=tambah_akun&aksi=edit''</script>";
              
          }
          } else{
          echo "<script>alert('Data gagal disimpan')</script>";
          echo "<script>window.location='../admin.php?page=tambah_akun&aksi=edit''</script>";
          }  
          
          



      }
  }
}
if ($_GET['proses']=='delete') {
    $koneksi=mysqli_connect('localhost','root','','pbl_database');
    $deleted=mysqli_query($koneksi,"DELETE FROM user WHERE id_user = '$_GET[hapus]'");
    if($deleted){
        echo "<script>window.location='../admin.php?page=tambah_akun'</script>";
        
    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
        echo "<script>window.location='../admin.php?page=tambah_akun'</script>";
    }
}


?>