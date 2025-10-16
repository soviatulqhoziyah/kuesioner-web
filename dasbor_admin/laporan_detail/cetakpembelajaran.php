<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan pembelajaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" /> 
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

<!-- list mhs -->
<h2 class="mt-5">Laporan Kuesioner Pembelajaran</h2>
<p>Pilih Jurusan untuk dapat mencetak laporan</p>

<!-- Dropdown Tahun Ajaran -->
<div class="col-md-6 mt-3">
  <div class="btn-group">
    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      Tahun Ajaran
    </button>
    <ul class="dropdown-menu">
      <?php
      $currentYear = date('Y');
      $startYear = 2020;

      // Tentukan tahun ajaran terkini berdasarkan tahun saat ini
      $currentTahunAjaran = ($currentYear - 2020) % 2 == 0 ? $currentYear . '-' . ($currentYear + 1) : ($currentYear - 1) . '-' . $currentYear;

      // Menampilkan opsi tahun ajaran
      for ($year = $startYear; $year <= $currentYear; $year++) {
          $nextYear = $year + 1;
          $tahunAjaran = $year . '-' . $nextYear;
          // Tentukan tahun ajaran terkini sebagai default
          echo "<li><a class='dropdown-item' href='admin.php?page=cetak_pembelajaran&tahun_ajaran=$tahunAjaran&semester=" . (isset($_GET['semester']) ? $_GET['semester'] : 'ganjil') . "&jurusan=" . (isset($_GET['jurusan']) ? $_GET['jurusan'] : '') . "'>$tahunAjaran</a></li>";
      }
      ?>
    </ul>
  </div>
  <!-- Dropdown Semester -->
  <div class="btn-group ms-2">
    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      Semester
    </button>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="admin.php?page=cetak_pembelajaran&tahun_ajaran=<?= isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : $currentTahunAjaran ?>&semester=ganjil&jurusan=<?= isset($_GET['jurusan']) ? $_GET['jurusan'] : '' ?>">Ganjil</a></li>
      <li><a class="dropdown-item" href="admin.php?page=cetak_pembelajaran&tahun_ajaran=<?= isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : $currentTahunAjaran ?>&semester=genap&jurusan=<?= isset($_GET['jurusan']) ? $_GET['jurusan'] : '' ?>">Genap</a></li>
    </ul>
  </div>

  <!-- Dropdown Jurusan -->
  <?php if ($_SESSION['level'] === 'admin'): ?>
  <div class="btn-group ms-2">
    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      Jurusan
    </button>
    <ul class="dropdown-menu">
      <?php
      // Query untuk mengambil data jurusan
      include '../koneksi.php';
      $jurusanQuery = "SELECT DISTINCT jurusan FROM prodi";
      $jurusanResult = mysqli_query($koneksi, $jurusanQuery);

      // Mendapatkan jurusan yang aktif
      $activeJurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

      while ($jurusan = mysqli_fetch_array($jurusanResult)) :
        $jurusanName = $jurusan['jurusan'];
        $activeClass = ($jurusanName == $activeJurusan) ? 'active' : '';
        echo "<li><a class=\"dropdown-item $activeClass\" href=\"admin.php?page=cetak_pembelajaran&tahun_ajaran=" . (isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : $currentTahunAjaran) . "&semester=" . (isset($_GET['semester']) ? $_GET['semester'] : 'ganjil') . "&jurusan=$jurusanName\">$jurusanName</a></li>";
      endwhile;
      ?>
    </ul>
  </div>
  <?php endif; ?>
</div>

<!-- Tabel Data Responden Pembelajaran -->
<div class="table-responsive mx-0 mt-3 mb-5">
  <table id="tabelmhs" class="table table-bordered table-striped mt-3">
    <thead>
      <tr class="table-primary">
        <th>No</th>
        <th>Prodi</th>
        <th>Jurusan</th>
        <th>Tahun Ajaran</th>
        <th>Semester</th>
        <th>Jml Responden</th>
        <th>Reliable</th>
        <th>Responsiveness</th>
        <th>Assurance</th>
        <th>Empaty</th>
        <th>Tangible</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      include '../koneksi.php';

      // Mengambil tahun, semester, dan jurusan yang dipilih
      $tahun_terpilih = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : $currentTahunAjaran;
      $semester_terpilih = isset($_GET['semester']) ? $_GET['semester'] : 'Ganjil'; // Default semester adalah Ganjil
      $jurusan_terpilih = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

      // Modifikasi query untuk menambahkan kondisi WHERE berdasarkan tahun, semester, dan jurusan
      $query = "SELECT  
                  j.prodi, j.tahun_ajaran, j.reliable, j.responsiveness, j.assurance, j.empaty, j.tangible, j.jumlah_responden,
                  p.nama_prodi, p.jurusan, j.semester
                FROM 
                  laporan_responden_pembelajaran j
                JOIN 
                  prodi p ON j.prodi = p.id_prodi
                WHERE 
                  j.tahun_ajaran = '$tahun_terpilih'";

      // Jika semester dipilih, tambahkan kondisi semester pada query
      if ($semester_terpilih) {
        $query .= " AND j.semester = '$semester_terpilih'";
      }

      // Jika jurusan dipilih, tambahkan kondisi jurusan pada query
      if ($jurusan_terpilih) {
        $query .= " AND p.jurusan = '$jurusan_terpilih'";
      }

      $tampil = mysqli_query($koneksi, $query);

      while ($data = mysqli_fetch_array($tampil)) :
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $data['nama_prodi'] ?></td>
          <td><?= $data['jurusan'] ?></td>
          <td><?= $data['tahun_ajaran'] ?></td>
          <td><?= $data['semester'] ?></td>
          <td><?= $data['jumlah_responden'] ?></td>
          <!-- Konversi nilai reliable -->
          <td>
            <?php
              if ($data['reliable'] === NULL) {
                echo '-';
              } elseif ($data['reliable'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['reliable'] > 0.25 && $data['reliable'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['reliable'] > 0.5 && $data['reliable'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>
          <!-- Konversi nilai responsiveness -->
          <td>
            <?php
              if ($data['responsiveness'] === NULL) {
                echo '-';
              } elseif ($data['responsiveness'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['responsiveness'] > 0.25 && $data['responsiveness'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['responsiveness'] > 0.5 && $data['responsiveness'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>
          <!-- Konversi nilai assurance -->
          <td>
            <?php
              if ($data['assurance'] === NULL) {
                echo '-';
              } elseif ($data['assurance'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['assurance'] > 0.25 && $data['assurance'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['assurance'] > 0.5 && $data['assurance'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>
          <!-- Konversi nilai empaty -->
          <td>
            <?php
              if ($data['empaty'] === NULL) {
                echo '-';
              } elseif ($data['empaty'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['empaty'] > 0.25 && $data['empaty'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['empaty'] > 0.5 && $data['empaty'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>
          <!-- Konversi nilai tangible -->
          <td>
            <?php
              if ($data['tangible'] === NULL) {
                echo '-';
              } elseif ($data['tangible'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['tangible'] > 0.25 && $data['tangible'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['tangible'] > 0.5 && $data['tangible'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>
        </tr>
      <?php endwhile; ?>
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
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.excel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/vfs_fonts.min.js"></script>

<script>
$(document).ready(function() {

    var urlParams = new URLSearchParams(window.location.search);
    var jurusanFromURL = urlParams.get('jurusan');

    var table = $('#tabelmhs').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                text: 'Cetak PDF',
                className: 'btn btn-danger',
                exportOptions: {
                    columns: [1, 3, 4, 5, 6, 7, 8, 9]
                },
                customize: function(win) {
                    $(win.document.head).find('title').text('');
                    $(win.document.body).find('h1, h2, h3, h4, .dashboard-title').remove();
                    // Mendapatkan tanggal terkini
                    const currentDate = new Date();
                    const day = currentDate.getDate().toString().padStart(2, '0');
                    const monthIndex = currentDate.getMonth();
                    const year = currentDate.getFullYear();
                    
                    const bulan = [
                        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                    ];
                    const formattedDate = `${day} ${bulan[monthIndex]} ${year}`;
                    $(win.document.body).css('font-size', '10pt')
                        .css('font-family', 'Times New Roman, serif')
                        .prepend(`
                            <div style="text-align: start; margin-bottom: 20px;">
                                <img src="../assets/img/header_laporan2.png" alt="Header Image" style="width: 100%; height: 12%; margin-bottom: 10px; margin-top: 10px;">
                                <h4 style="font-family: 'Times New Roman', serif; font-weight: bold; font-size: 15pt;">Laporan Kuesioner Kepuasan Pembelajaran</h4>
                                <p style="font-size: 13pt;">Nomor : </p>
                            </div>
                        `)
                        .append(`
                            <div style="position: fixed; bottom: 0; text-align: end; width: 100%; margin-top: 20px;">
                                <p style="font-size: 12pt;">Padang : ${formattedDate}</p></br></br></br></br>
                                <img src="../assets/img/ttd.png" alt="Header Image" style="width: 25%; height: auto; margin-bottom: 10px;">
                            </div>
                        `);
                },
                filename: 'Laporan Kuesioner Kepuasan Pembelajaran',
                enabled: false // Disable the print button
            },
            {
                extend: 'excel',
                text: 'Cetak Excel',
                className: 'btn btn-secondary',
                filename: 'Laporan Kuesioner Kepuasan Pembelajaran'
            }
        ],
        searching: true,
        paging: false,
        info: false
    });

    if (jurusanFromURL) {
        // Enable tombol Print
        var printButton = table.button(0);
        printButton.enable();
    }

    // Event listener untuk item dropdown jurusan
    $('.dropdown-menu .dropdown-item').on('click', function() {
        var selectedJurusan = $(this).text();
        var printButton = table.button(0);

        var currentURL = window.location.href.split('?')[0];
        var newURL = currentURL + '?jurusan=' + encodeURIComponent(selectedJurusan);
        window.location.href = newURL;

        if (selectedJurusan === jurusanFromURL) {
            printButton.enable(); // Enable tombol print
        } else {
            printButton.disable(); // Disable tombol print
        }
    });

    $('#tabelmhs').on('click', '.dt-button', function(e) {
        if (jurusanFromURL == null) {
            e.preventDefault();
            alert("Silahkan pilih jurusan terlebih dahulu sebelum mencetak laporan.");
        }
    });
});
</script>



</div>
</body>
</html>
