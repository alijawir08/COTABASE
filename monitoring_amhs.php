<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// 1. Parameter Filter
$tgl_pilih = $_GET['tanggal'] ?? date('Y-m-d');
$tgl_hari_ini = date('Y-m-d');
$shift = $_GET['shift'] ?? 'PS';
$is_history = ($tgl_pilih != $tgl_hari_ini);

// 2. Tentukan Jam Berdasarkan Shift
$jam_cols = ($shift == 'PS') ? 
    ['0200', '0400', '0600', '0800', '1000', '1200'] : 
    ['1400', '1600', '1800', '2000', '2200', '2400'];

// 3. Deteksi Jam Terakhir yang Terisi (untuk Ranking Penambahan)
$jam_sekarang = $jam_cols[0];
$jam_sebelumnya = null;

// Perbaikan Logika Query agar tidak Syntax Error
$base_table = $is_history ? "rekap_amhs" : "monitoring_amhs";
$initial_where = $is_history ? "WHERE tanggal='$tgl_pilih'" : "WHERE 1=1";

foreach ($jam_cols as $idx => $jam) {
    $sql_check = "SELECT COUNT(*) as jml FROM $base_table $initial_where AND rx_$jam IS NOT NULL";
    $check = mysqli_query($conn, $sql_check);
    
    if ($check) {
        $r_check = mysqli_fetch_assoc($check);
        if ($r_check['jml'] > 0) {
            $jam_sekarang = $jam;
            $jam_sebelumnya = ($idx > 0) ? $jam_cols[$idx - 1] : null;
        }
    }
}

// 4. Ambil Data
$source_table_query = $is_history ? "rekap_amhs WHERE tanggal='$tgl_pilih'" : "monitoring_amhs";
$q_data = mysqli_query($conn, "SELECT * FROM $source_table_query ORDER BY no ASC");

$ranking_data = [];
$tabel_rows = []; 

if ($q_data) {
    while ($row = mysqli_fetch_assoc($q_data)) {
        $tabel_rows[] = $row;
        
        $val_rx = (int)($row["rx_$jam_sekarang"] ?? 0);
        $val_tx = (int)($row["tx_$jam_sekarang"] ?? 0);
        
        if ($jam_sebelumnya) {
            $diff_rx = $val_rx - (int)($row["rx_$jam_sebelumnya"] ?? 0);
            $diff_tx = $val_tx - (int)($row["tx_$jam_sebelumnya"] ?? 0);
        } else {
            $diff_rx = $val_rx;
            $diff_tx = $val_tx;
        }

        $diff_rx = ($diff_rx < 0) ? 0 : $diff_rx;
        $diff_tx = ($diff_tx < 0) ? 0 : $diff_tx;

        $ranking_data[] = [
            'address' => $row['address'],
            'rx' => $diff_rx,
            'tx' => $diff_tx,
            'total' => $diff_rx + $diff_tx
        ];
    }
}

// Urutkan: Total kenaikan terkecil (stagnan) ke terbesar
usort($ranking_data, function($a, $b) { return $a['total'] <=> $b['total']; });

$labels_graph = array_column($ranking_data, 'address');
$data_rx_graph = array_column($ranking_data, 'rx');
$data_tx_graph = array_column($ranking_data, 'tx');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AMHS Monitoring - Smart Analysis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f4f6f9; font-family: 'Inter', sans-serif; }
        .bg-stagnan { background-color: #ffe5e5 !important; color: #d90429; font-weight: bold; }
        .bg-anomali { background-color: #fff8e1 !important; color: #f59e0b; }
        .bg-normal { background-color: #e8f5e9 !important; color: #2e7d32; }
        
        /* Perbaikan Warna Header agar Teks Putih Terang */
        th { 
            font-size: 11px; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            background-color: #212529 !important; 
            color: #ffffff !important; 
            text-align: center; 
            vertical-align: middle;
            border: 1px solid #373b3e !important;
        }
        
        /* Sticky Column Header juga harus Hitam-Putih */
        thead th.sticky-col {
            background-color: #212529 !important;
            color: #ffffff !important;
            z-index: 3;
        }

        .sticky-col { 
            position: sticky; 
            left: 0; 
            background: white !important; 
            z-index: 2; 
            border-right: 2px solid #dee2e6 !important; 
        }
        
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        td { font-size: 13px; vertical-align: middle; text-align: center; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold"><i class="fa fa-broadcast-tower text-primary me-2"></i>AMHS Monitoring System</h2>
            <p class="text-muted small">Periode: <strong><?= $jam_sebelumnya ?? 'Awal' ?></strong> s/d <strong><?= $jam_sekarang ?> UTC</strong></p>
        </div>
        <div class="col-md-6 text-end">
            <form class="row g-2 justify-content-end" method="GET">
                <div class="col-auto">
                    <input type="date" name="tanggal" class="form-control" value="<?= $tgl_pilih ?>">
                </div>
                <div class="col-auto">
                    <select name="shift" class="form-select">
                        <option value="PS" <?= $shift=='PS'?'selected':'' ?>>Pagi-Siang (02-12 UTC)</option>
                        <option value="Malam" <?= $shift=='Malam'?'selected':'' ?>>Malam (14-24 UTC)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark px-4">Buka Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Ranking Kenaikan Berita</h6>
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadChart()"><i class="fa fa-download"></i></button>
                </div>
                <div style="height: 500px; overflow-y: auto;">
                    <canvas id="rankingChart"></canvas>
                </div>
                <div class="mt-3 p-2 bg-light rounded border-start border-4 border-warning">
                    <small class="text-muted d-block">Urutan atas: Address paling <strong>stagnan</strong> (kenaikan rendah).</small>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th rowspan="2" class="sticky-col">Address</th>
                                <?php foreach($jam_cols as $j): ?>
                                    <th colspan="2"><?= substr($j,0,2).'.00' ?></th>
                                <?php endforeach; ?>
                            </tr>
                            <tr>
                                <?php foreach($jam_cols as $j): ?>
                                    <th>RX</th><th>TX</th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tabel_rows as $row): ?>
                            <tr>
                                <td class="sticky-col text-start fw-bold"><?= $row['address'] ?></td>
                                <?php
                                foreach($jam_cols as $idx => $j):
                                    foreach(['rx', 'tx'] as $type):
                                        $curr = $row[$type . "_" . $j];
                                        $class = "";
                                        if($idx > 0 && !is_null($curr)) {
                                            $prev = $row[$type . "_" . $jam_cols[$idx-1]];
                                            if(!is_null($prev)) {
                                                $diff = (int)$curr - (int)$prev;
                                                if($diff <= 0) $class = "bg-stagnan";
                                                elseif($diff <= 5) $class = "bg-anomali";
                                                else $class = "bg-normal";
                                            }
                                        }
                                        echo "<td class='$class'>".(is_null($curr) ? '-' : $curr)."</td>";
                                    endforeach;
                                endforeach;
                                ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php if(!$is_history): ?>
            <div class="mt-3 d-flex justify-content-between">
                <a href="input_amhs.php" class="btn btn-primary shadow-sm"><i class="fa fa-edit me-2"></i>Update Data</a>
                <form action="proses_rekap.php" method="POST">
                    <button type="submit" name="arsip_data" class="btn btn-danger shadow-sm" onclick="return confirm('Pindahkan data ke Rekap dan Reset tabel harian?')">
                        <i class="fa fa-archive me-2"></i>Arsip & Reset
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const ctxRank = document.getElementById('rankingChart').getContext('2d');
const myChart = new Chart(ctxRank, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels_graph) ?>,
        datasets: [{
            label: 'Penambahan RX',
            data: <?= json_encode($data_rx_graph) ?>,
            backgroundColor: '#0d6efd',
            borderRadius: 4
        }, {
            label: 'Penambahan TX',
            data: <?= json_encode($data_tx_graph) ?>,
            backgroundColor: '#dc3545',
            borderRadius: 4
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(c) { 
                        return c.dataset.label + ': ' + (c.parsed.x === 0 ? 'STAGNAN (0)' : '+' + c.parsed.x); 
                    }
                }
            }
        },
        scales: {
            x: { beginAtZero: true, grid: { display: false } },
            y: { ticks: { font: { size: 10, weight: 'bold' } } }
        }
    }
});

function downloadChart() {
    const link = document.createElement('a');
    link.download = 'AMHS-Ranking-<?= date('Ymd-Hi') ?>.png';
    link.href = myChart.toBase64Image();
    link.click();
}
</script>
</body>
</html>