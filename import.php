<?php
// Koneksi ke database MySQL
require 'vendor/autoload.php';
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pbl_database"; // Ganti dengan nama database Anda

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $err = "";
    $ekstensi = "";
    $succes = "";


    $file_name = $_FILES['filexls']['name'];
    $file_data = $_FILES['filexls']['tmp_name'];

    if (empty($file_name)) {
        $err .= "<li>Silahkan masukan file yang kamu inginkan</li>";
    } else {
        $ekstensi = pathinfo($file_name)['extension'];
    }

    $ekstensi_allowed = array("xls", "xlsx");
    if (!in_array($ekstensi, $ekstensi_allowed)) {
        $err .= "<li>Silahkan masukan file tipe xls, atau xlsx. file yang kamu masukan <b>$file_name</b> punya tipe <b>$ekstensi</b></li>";
    }

    if (empty($err)) {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile("$file_data");
        $spreadsheet = $reader->load($file_data);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        $jumlah_data = 0;
        for ($i=1; $i < count($sheetData); $i++) { 
                $nim = $sheetData[$i][0];
                $nip = $sheetData[$i][1];
                $role = $sheetData[$i][2];
                $password = $sheetData[$i][3];

                // Menangani jika nilai kosong atau string kosong untuk NIM dan kolom lainnya
                $nim = ($nim === '' || $nim === NULL) ? NULL : $nim;
                $nip = ($nip === '' || $nip === NULL) ? NULL : $nip;
                $role = ($role === '' || $role === NULL) ? NULL : $role;
                $password = ($password === '' || $password === NULL) ? NULL : md5($password);

            // echo "$nim - $nip - $role - $pw<br/>";

            // Pemeriksaan duplikasi: Cek apakah kombinasi NIM, NIP, dan ROLE sudah ada di database
            $checkDuplicateQuery = "SELECT COUNT(*) FROM user WHERE 
                         (nim = ? OR nim IS NULL) AND 
                         (nip = ? OR nip IS NULL) AND 
                         (role = ? OR role IS NULL)";
            $stmtCheck = $conn->prepare($checkDuplicateQuery);
            $stmtCheck->bind_param("sss", $nim, $nip, $role);
            $stmtCheck->execute();
            $stmtCheck->bind_result($count);
            $stmtCheck->fetch();
            $stmtCheck->close();

            // Jika data belum ada (count == 0), maka lakukan INSERT
            if ($count == 0) {
                $insertQuery = "INSERT INTO user (id_user, nim, nip, role, password) VALUES (NULL, ?, ?, ?, ?)";
                $stmtInsert = $conn->prepare($insertQuery);
                $stmtInsert->bind_param("ssss", $nim, $nip, $role, $password);  // "s" untuk string
                $stmtInsert->execute();
                $stmtInsert->close();

                $jumlah_data++;
            } else {
                // Jika sudah ada, bisa memilih untuk tidak melakukan apa-apa atau memperbarui data (UPDATE)
                // echo "Data sudah ada: $nim, $nip, $role. Tidak ditambahkan.<br>";
                $err = "Data duplikat, sebagian ataupun semua data duplikat tidak ditambahkan";
            }
        }
        

        if ($jumlah_data > 0) {
            $succes = "$jumlah_data data berhasil dimasukan ke database";
        }
    }

    if ($err) {
        ?>
        <div class="alert alert-danger">
            <ul><?php echo $err ?></ul>
        </div>
        <?php
    }

    if ($succes) {
        ?>
        <div class="alert alert-primary">
            <ul><?php echo $succes ?></ul>
        </div>
        <?php
    }


}

$conn->close();
?>
