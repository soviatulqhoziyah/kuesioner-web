<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan mitra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css" /> 
    <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

<!-- list mhs -->
<h2 class="mt-5">Laporan Kuesioner Mitra</h2>

<!-- Dropdown Button untuk memilih tahun -->
<div class="mt-3">
  <div class="btn-group">
    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      Pilih Tahun
    </button>
    <ul class="dropdown-menu">
      <?php
        $currentYear = date("Y");
        for ($year = 2020; $year <= $currentYear; $year++) {

          $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $year) ? 'active' : '';
          echo "<li><a class=\"dropdown-item $selected\" href=\"admin.php?page=cetak_mitra&tahun=$year\">$year</a></li>";
        }
      ?>
    </ul>
  </div>
</div>

<div class="mx-0 mt-3 mb-5">
  <table id="tabelmhs" class="table table-bordered table-striped mt-3">
    <thead>
      <tr class="table-primary">
        <th>No</th>
        <th>Bidang Kerja Sama</th>
        <th>Tahun</th>
        <th>Jml Responden</th>
        <th>Umum</th>
        <th>p3m</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      include '../koneksi.php';

      $tahun_terpilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
      $tampil = mysqli_query($koneksi, "SELECT * FROM laporan_responden_mitra WHERE tahun = '$tahun_terpilih'");

      while ($data = mysqli_fetch_array($tampil)) :
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $data['bidang_kerja_sama'] ?></td>
          <td><?= $data['tahun'] ?></td>
          <td><?= $data['jumlah_responden'] ?></td>
          <!-- Konversi nilai umum -->
          <td>
            <?php
              if ($data['umum'] === NULL) {
                echo '-';
              } elseif ($data['umum'] <= 0.25) {
                echo 'Kurang';
              } elseif ($data['umum'] > 0.25 && $data['umum'] <= 0.5) {
                echo 'Cukup';
              } elseif ($data['umum'] > 0.5 && $data['umum'] <= 0.75) {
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
    $('#tabelmhs').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                text: 'Cetak PDF',
                className: 'btn btn-danger',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5]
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
                                <h4 style="font-family: 'Times New Roman', serif; font-weight: bold;">Laporan Kuesioner Kepuasan Mitra</h4>
                                <p>Nomor : </p>
                            </div>
                        `)
                        .append(`
                            <div style="position: fixed; bottom: 0; text-align: end; width: 100%; margin-top: 20px;">
                                <p>Padang : ${formattedDate}</p></br></br></br></br>
                                <img src="../assets/img/ttd.png" alt="Header Image" style="width: 30%; height: auto; margin-bottom: 10px;">
                            </div>
                        `);
                },
                filename: 'Laporan Kuesioner Kepuasan Mitra'
            },
            {
                extend: 'excel',
                text: 'Excel',
                className: 'btn btn-success',
                filename: 'Laporan Kuesioner Kepuasan Mitra'
            }
        ],
        searching: true,
        paging: false,
        info: false
    });
});
</script>


</div>
</body>
</html>
