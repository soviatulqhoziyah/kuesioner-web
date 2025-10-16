
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" /> 
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

<!-- list mhs -->
<h2 class="mt-5">Laporan Kuesioner Mahasiswa</h2>
<p>Pilih Jurusan untuk dapat mencetak laporan</p>

<!-- Dropdown Button untuk memilih tahun -->
<div class="mt-3">
  <div class="btn-group">
    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      Pilih Tahun
    </button>
    <ul class="dropdown-menu">
      <?php
      $currentYear = date("Y");
      for ($year = 2020; $year <= $currentYear; $year++) :
        $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $year) ? 'active' : '';
        $jurusanParam = isset($_GET['jurusan']) ? '&jurusan=' . $_GET['jurusan'] : '';
        echo "<li><a class=\"dropdown-item $selected\" href=\"admin.php?page=cetak_mahasiswa&tahun=$year$jurusanParam\">$year</a></li>";
      endfor;
      ?>
    </ul>
  </div>
  <!-- Dropdown Pilih Jurusan -->
  <!-- Hanya tampilkan item Tambah Akun untuk 'admin' -->
  <?php if ($_SESSION['level'] === 'admin'): ?>
  <div class="btn-group ms-2">
    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        Pilih Jurusan
    </button>
    <ul class="dropdown-menu" id="jurusanDropdown">
        <?php
        include '../koneksi.php';
        $jurusanQuery = "SELECT DISTINCT jurusan FROM prodi";
        $jurusanResult = mysqli_query($koneksi, $jurusanQuery);

        $activeJurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

        while ($jurusan = mysqli_fetch_array($jurusanResult)) :
            $jurusanName = $jurusan['jurusan'];
            $activeClass = ($jurusanName == $activeJurusan) ? 'active' : '';
            echo "<li><a class=\"dropdown-item $activeClass\" href=\"#\" onclick=\"filterByJurusan('$jurusanName')\">$jurusanName</a></li>";
        endwhile;
        ?>
    </ul>
  </div>
  <?php endif; ?>

</div>



<!-- Table untuk Menampilkan Laporan -->
<div class="table-responsive mx-0 mt-3 mb-5">
  <table id="tabelmhs" class="table table-bordered table-striped mt-3">
    <thead>
      <tr class="table-primary">
        <th>No</th>
        <th>Prodi</th>
        <th>Jurusan</th>
        <th>Tahun</th>
        <th>Jml Responden</th>
        <th>Tata Pamong</th>
        <th>Kerja Sama</th>
        <th>Mahasiswa Baru</th>
        <th>Mahasiswa Layanan</th>
        <th>Mahasiswa Pustaka</th>
        <th>Mahasiswa Akademik</th>
        <th>SDM</th>
        <th>Keuangan Sarpas</th>
        <th>Pendidikan</th>
        <th>P3M</th>
      </tr>
    </thead>
    <tbody id="prodiTableBody">
      <?php

        include '../koneksi.php';

      $tahun_terpilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
      $jurusan_terpilih = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

      // Query untuk menampilkan data berdasarkan tahun dan jurusan
      $query = "SELECT  
                  j.prodi, j.tahun, j.tata_pamong, j.kerja_sama, j.mahasiswa_baru, j.mahasiswa_layanan, 
                  j.mahasiswa_pustaka, j.mahasiswa_akademik, j.sdm, j.keusarpras, j.pendidikan, j.p3m, 
                  j.jumlah_responden, p.nama_prodi, p.jurusan
                FROM 
                  laporan_responden_mahasiswa j
                JOIN 
                  prodi p ON j.prodi = p.id_prodi
                WHERE 
                  j.tahun = '$tahun_terpilih'";

      if ($jurusan_terpilih != '') {
        $query .= " AND p.jurusan = '$jurusan_terpilih'";
      }

      $tampil = mysqli_query($koneksi, $query);

      $no = 1;
      while ($data = mysqli_fetch_array($tampil)) :
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $data['nama_prodi'] ?></td>
          <td><?= $data['jurusan'] ?></td>
          <td><?= $data['tahun'] ?></td>
          <td><?= $data['jumlah_responden'] ?></td>

          <!-- Konversi nilai tata_pamong -->
          <td>
            <?php
              if ($data['tata_pamong'] === NULL) {
                echo '-';
              } elseif ($data['tata_pamong'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['tata_pamong'] > 0.25 && $data['tata_pamong'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['tata_pamong'] > 0.5 && $data['tata_pamong'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai kerja_sama -->
          <td>
            <?php
              if ($data['kerja_sama'] === NULL) {
                echo '-';
              } elseif ($data['kerja_sama'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['kerja_sama'] > 0.25 && $data['kerja_sama'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['kerja_sama'] > 0.5 && $data['kerja_sama'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai mahasiswa_baru -->
          <td>
            <?php
              if ($data['mahasiswa_baru'] === NULL) {
                echo '-';
              } elseif ($data['mahasiswa_baru'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['mahasiswa_baru'] > 0.25 && $data['mahasiswa_baru'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['mahasiswa_baru'] > 0.5 && $data['mahasiswa_baru'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai mahasiswa_layanan -->
          <td>
            <?php
              if ($data['mahasiswa_layanan'] === NULL) {
                echo '-';
              } elseif ($data['mahasiswa_layanan'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['mahasiswa_layanan'] > 0.25 && $data['mahasiswa_layanan'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['mahasiswa_layanan'] > 0.5 && $data['mahasiswa_layanan'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai mahasiswa_pustaka -->
          <td>
            <?php
              if ($data['mahasiswa_pustaka'] === NULL) {
                echo '-';
              } elseif ($data['mahasiswa_pustaka'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['mahasiswa_pustaka'] > 0.25 && $data['mahasiswa_pustaka'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['mahasiswa_pustaka'] > 0.5 && $data['mahasiswa_pustaka'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai mahasiswa_akademik -->
          <td>
            <?php
              if ($data['mahasiswa_akademik'] === NULL) {
                echo '-';
              } elseif ($data['mahasiswa_akademik'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['mahasiswa_akademik'] > 0.25 && $data['mahasiswa_akademik'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['mahasiswa_akademik'] > 0.5 && $data['mahasiswa_akademik'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai SDM -->
          <td>
            <?php
              if ($data['sdm'] === NULL) {
                echo '-';
              } elseif ($data['sdm'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['sdm'] > 0.25 && $data['sdm'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['sdm'] > 0.5 && $data['sdm'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai keuangan_sarpas -->
          <td>
            <?php
              if ($data['keusarpras'] === NULL) {
                echo '-';
              } elseif ($data['keusarpras'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['keusarpras'] > 0.25 && $data['keusarpras'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['keusarpras'] > 0.5 && $data['keusarpras'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai pendidikan -->
          <td>
            <?php
              if ($data['pendidikan'] === NULL) {
                echo '-';
              } elseif ($data['pendidikan'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['pendidikan'] > 0.25 && $data['pendidikan'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['pendidikan'] > 0.5 && $data['pendidikan'] <= 0.75) {
                echo 'Baik';
              } else {
                echo 'Baik Sekali';
              }
            ?>
          </td>

          <!-- Konversi nilai p3m -->
          <td>
            <?php
              if ($data['p3m'] === NULL) {
                echo '-';
              } elseif ($data['p3m'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['p3m'] > 0.25 && $data['p3m'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['p3m'] > 0.5 && $data['p3m'] <= 0.75) {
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

<script>
function filterByJurusan(jurusan) {
  const tahun = '<?php echo isset($_GET["tahun"]) ? $_GET["tahun"] : date("Y"); ?>';
  window.location.href = `admin.php?page=cetak_mahasiswa&tahun=${tahun}&jurusan=${jurusan}`;
}
</script>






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
    var jurusanFromURL = new URLSearchParams(window.location.search).get('jurusan');

    var table = $('#tabelmhs').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                text: 'Cetak PDF',
                className: 'btn btn-danger',
                exportOptions: {
                    columns: [1,3,4,5,6,7,8,9,10,11,12,13,14]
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
                                <h4 style="font-family: 'Times New Roman', serif; font-weight: bold; font-size: 15pt;">Laporan Kuesioner Kepuasan Mahasiswa</h4>
                                <p style="font-size: 13pt;">Nomor : </p>
                            </div>
                        `)
                        .append(`
                            <div style="position: absolute;bottom: 0; text-align: end; width: 100%; margin-top: 150px;">
                                <p style="font-size: 13pt;">Padang : ${formattedDate}</p></br></br></br></br>
                                <img src="../assets/img/ttd.png" alt="Header Image" style="width: 25%; height: auto; margin-bottom: 10px;">
                            </div>
                        `);
                },
                filename: 'Laporan Kuesioner Kepuasan Mahasiswa',
                enabled: jurusanFromURL ? true : false
            },
            {
                extend: 'excel',
                text: 'Cetak Excel',
                className: 'btn btn-secondary',
                filename: 'Laporan Kuesioner Kepuasan Mahasiswa'
            }
        ],
        searching: true,
        paging: false,
        info: false
    });

    window.filterByJurusan = function(jurusan) {

        var currentURL = window.location.href.split('?')[0];
        var newURL = currentURL + '?page=cetak_mahasiswa&jurusan=' + encodeURIComponent(jurusan);
        window.location.href = newURL; 
        var printButton = table.button(0);
        printButton.enable();
    };

    $('#tabelmhs').on('click', '.dt-button', function(e) {
        if (!jurusanFromURL) {
            e.preventDefault();
            alert("Silahkan pilih jurusan terlebih dahulu sebelum mencetak laporan.");
        }
    });
});

</script>

</div>
</body>
</html>
