<?php
    if(isset($_POST['simpan'])){
        $a=$_POST['a'];
        $b=$_POST['b'];
        $c=$_POST['c'];
        $d=$_POST['d'];
    
        include '../koneksi.php';
        $simpan=mysqli_query($koneksi,"INSERT INTO kontak_dan_pesan (nama, email, subject, pesan) values('$a','$b','$c', '$d')");
          
        if($simpan){
            echo "<script>alert('Terima kasih atas atas partisipasinya')</script>";
            echo "<script>window.location='../index.php'</script>";
            
    
        }else{
            echo "<script>alert('Data Gagal Disimpan')</script>";
        }
      }




?>