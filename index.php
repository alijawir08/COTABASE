<?php
session_start();

// 1. Proteksi Halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php'; 

// 2. Mengambil data user dari Session
$nama_user = $_SESSION['nama']; 
$unit_user = $_SESSION['unit']; 
$tgl_hari_ini = date('d F Y');

// 3. Query opsional untuk statistik (Contoh: menghitung jumlah baris di tabel amhs)
$query_amhs = mysqli_query($conn, "SELECT COUNT(*) as total FROM monitoring_amhs");
$data_amhs = mysqli_fetch_assoc($query_amhs);
$total_channels = $data_amhs['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotabase - Dashboard Operasional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: #212529; color: white; padding-top: 20px; position: fixed; }
        .nav-link { color: #adb5bd; transition: 0.3s; padding: 10px 15px; }
        .nav-link:hover { color: white; background: #343a40; border-radius: 5px; }
        .nav-link.active { color: white; background: #0d6efd; border-radius: 5px; }
        .submenu { padding-left: 20px; font-size: 0.9em; list-style: none; }
        .user-panel { padding: 15px; background: #2c3136; border-radius: 8px; margin: 0 10px 20px 10px; border-left: 4px solid #0d6efd; }
        main { margin-left: 16.666667%; } /* Offset untuk sidebar col-md-2 */
        
        @media (max-width: 768px) {
            .sidebar { position: relative; min-height: auto; }
            main { margin-left: 0; }
        }
        .card-stats { transition: transform 0.2s; cursor: pointer; }
        .card-stats:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="position-sticky">
                <h4 class="text-center mb-4 text-primary fw-bold"><i class="fa fa-database me-2"></i>COTABASE</h4>
                
                <div class="user-panel">
                    <small class="text-muted d-block">Active User:</small>
                    <span class="fw-bold d-block"><?php echo $nama_user; ?></span>
                    <span class="badge bg-primary" style="font-size: 0.7rem;"><?php echo $unit_user; ?></span>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="fa fa-home me-2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="personil.php"><i class="fa fa-users me-2"></i> Personil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="lineup.php"><i class="fa fa-list-check me-2"></i> Lineup</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="coordination.php"><i class="fa fa-broadcast-tower me-2"></i> Live Coordination</a>
                    </li>
                    
                    <li class="nav-item mt-3">
                        <span class="nav-link text-secondary disabled fw-bold text-uppercase small">Laporan Harian</span>
                        <ul class="submenu">
                            <li><a class="nav-link py-1" href="departure.php"><i class="fa fa-plane-departure me-2"></i> Departure</a></li>
                            <li><a class="nav-link py-1" href="arrival.php"><i class="fa fa-plane-arrival me-2"></i> Arrival</a></li>
                            <li><a class="nav-link py-1" href="daily_activity.php"><i class="fa fa-tasks me-2"></i> Daily Report</a></li>
                            <li><a class="nav-link py-1" href="monitoring_amhs.php"><i class="fa fa-chart-line me-2"></i> Monitoring AMHS</a></li>
                        </ul>
                    </li>

                    <li class="nav-item mt-5">
                        <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                            <i class="fa fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Operational Dashboard</h1>
                <span class="badge bg-dark p-2 shadow-sm"><i class="fa fa-calendar me-2"></i> <?php echo $tgl_hari_ini; ?></span>
            </div>

            <div class="alert alert-white shadow-sm border-start border-4 border-primary d-flex align-items-center bg-white">
                <i class="fa fa-check-circle fa-3x text-primary me-3"></i>
                <div>
                    <h5 class="mb-0">Selamat Bertugas, <strong><?php echo $nama_user; ?></strong>!</h5>
                    <small class="text-muted">Unit: <?php echo $unit_user; ?> | Status: <span class="text-success fw-bold">Online</span></small>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 p-3 card-stats">
                        <div class="d-flex align-items-center">
                            <div class="bg-light-blue p-3 rounded-circle me-3">
                                <i class="fa fa-users fa-2x text-info"></i>
                            </div>
                            <div>
                                <div class="text-secondary small">Personil On Duty</div>
                                <h3 class="fw-bold mb-0">12</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 p-3 card-stats">
                        <div class="d-flex align-items-center">
                            <div class="bg-light-blue p-3 rounded-circle me-3">
                                <i class="fa fa-comments fa-2x text-primary"></i>
                            </div>
                            <div>
                                <div class="text-secondary small">Live Coordination</div>
                                <h3 class="fw-bold mb-0 text-primary">08</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <a href="monitoring_amhs.php" class="text-decoration-none">
                        <div class="card shadow-sm border-0 p-3 card-stats border-start border-4 border-warning">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle me-3 bg-warning bg-opacity-10">
                                    <i class="fa fa-chart-line fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <div class="text-secondary small">AMHS Channels</div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_channels; ?> <small class="fs-6 text-muted">Nodes</small></h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 p-4 mb-4">
                        <h5 class="fw-bold mb-3"><i class="fa fa-bullhorn me-2 text-danger"></i>Catatan Operasional</h5>
                        <p class="text-muted">Pastikan setiap kenaikan data pada Monitoring AMHS diinput tepat waktu setiap 2 jam (UTC) untuk menghindari anomali data statistik.</p>
                        <hr>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-outline-primary btn-sm">Lihat Semua Laporan</button>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>