<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// Filter Bulan & Tahun (Default bulan/tahun ini)
$m = $_GET['bulan'] ?? date('m');
$y = $_GET['tahun'] ?? date('Y');

// 1. Data untuk Grafik (Tren Harian di bulan tersebut)
$q_grafik = mysqli_query($conn, "SELECT tanggal, SUM(total_rx_harian) as tr, SUM(total_tx_harian) as tt 
                                 FROM rekap_amhs WHERE bulan='$m' AND tahun='$y' 
                                 GROUP BY tanggal ORDER BY tanggal ASC");
$labels = []; $val_rx = []; $val_tx = [];
while($g = mysqli_fetch_assoc($q_grafik)) {
    $labels[] = date('d', strtotime($g['tanggal']));
    $val_rx[] = $g['tr'];
    $val_tx[] = $g['tt'];
}

// 2. Data untuk Tabel Rekap Per Address
$q_tabel = mysqli_query($conn, "SELECT address, channel_no, SUM(total_rx_harian) as total_rx, SUM(total_tx_harian) as total_tx 
                                FROM rekap_amhs WHERE bulan='$m' AND tahun='$y' 
                                GROUP BY address ORDER BY total_rx DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Bulanan AMHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Rekapitulasi Bulanan AMHS</h2>
        <a href="monitoring_amhs.php" class="btn btn-secondary">Kembali ke Monitoring</a>
    </div>

    <div class="card border-0 shadow-sm mb-4 p-3">
        <form class="row g-2">
            <div class="col-md-3">
                <select name="bulan" class="form-select">
                    <?php
                    $bulan_list = ["01"=>"Januari","02"=>"Februari","03"=>"Maret","04"=>"April","05"=>"Mei","06"=>"Juni","07"=>"Juli","08"=>"Agustus","09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember"];
                    foreach($bulan_list as $key => $val) {
                        $sel = ($m == $key) ? 'selected' : '';
                        echo "<option value='$key' $sel>$val</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" value="<?= $y ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter Data</button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm mb-4 p-3">
        <h5 class="fw-bold text-center">Tren Trafik Berita (Bulan <?= $m ?> - <?= $y ?>)</h5>
        <canvas id="rekapChart" height="100"></canvas>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white">Total Berita Per Address (Accumulated)</div>
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>CH No</th>
                        <th>Address</th>
                        <th>Total RX</th>
                        <th>Total TX</th>
                        <th>Total Trafik</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php while($row = mysqli_fetch_assoc($q_tabel)): ?>
                    <tr>
                        <td><?= $row['channel_no'] ?></td>
                        <td class="fw-bold"><?= $row['address'] ?></td>
                        <td><?= number_format($row['total_rx']) ?></td>
                        <td><?= number_format($row['total_tx']) ?></td>
                        <td class="bg-light fw-bold"><?= number_format($row['total_rx'] + $row['total_tx']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('rekapChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Total RX',
            data: <?= json_encode($val_rx) ?>,
            backgroundColor: '#0d6efd'
        }, {
            label: 'Total TX',
            data: <?= json_encode($val_tx) ?>,
            backgroundColor: '#dc3545'
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>
</body>
</html>