<?php
if ($_GET['proses']=='insert') {
    if(isset($_POST['simpan'])){
        $a=$_POST['a'];
        $b=$_POST['b'];
    
        $koneksi=mysqli_connect('localhost','root','','pbl_database');
        $simpan=mysqli_query($koneksi,"INSERT INTO pertanyaan (pertanyaan, role_pertanyaan, kriteria) values('$a','pembelajaran','$b')");
          
        if($simpan){
            echo "<script>alert('Data Berhasil Disimpan')</script>";
            echo "<script>window.location='../admin.php?page=list_pembelajaran'</script>";
            
    
        }else{
            echo "<script>alert('Data Gagal Disimpan')</script>";
        }
      }
}
if ($_GET['proses']=='edit') {

    if(isset($_POST['simpan'])){
    $b=$_POST['b'];
    $c=$_POST['c'];
    $koneksi=mysqli_connect('localhost','root','','pbl_database');
    $update=mysqli_query($koneksi,"UPDATE pertanyaan set pertanyaan='$b',  kriteria='$c' WHERE id_pertanyaan= '$_POST[a]'");
      
    if($update){
        echo "<script>alert('Data Berhasil Disimpan')</script>";
        echo "<script>window.location='../admin.php?page=list_pembelajaran'</script>";
        

    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
  }
}
if ($_GET['proses']=='delete') {
    $koneksi=mysqli_connect('localhost','root','','pbl_database');
    $deleted=mysqli_query($koneksi,"DELETE FROM pertanyaan WHERE id_pertanyaan = '$_GET[hapus]'");
    if($deleted){
        echo "<script>window.location='../admin.php?page=list_pembelajaran'</script>";
        
    }else{
        echo "<script>alert('Data Gagal Disimpan')</script>";
    }
}


?>