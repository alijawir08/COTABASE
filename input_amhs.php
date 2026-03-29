<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

// 1. Logika Simpan Data Batch
if (isset($_POST['save_batch'])) {
    $jam_target = $_POST['jam_target']; // Contoh: rx_1400 atau tx_0200
    $nilai_array = $_POST['nilai'];     // Array berisi angka yang diinput

    $valid_columns = [
        'rx_0200','tx_0200','rx_0400','tx_0400','rx_0600','tx_0600',
        'rx_0800','tx_0800','rx_1000','tx_1000','rx_1200','tx_1200',
        'rx_1400','tx_1400','rx_1600','tx_1600','rx_1800','tx_1800',
        'rx_2000','tx_2000','rx_2200','tx_2200','rx_2400','tx_2400'
    ];

    if (!in_array($jam_target, $valid_columns)) {
        die('Kolom jam tidak valid.');
    }

    foreach ($nilai_array as $no => $nilai) {
        if ($nilai !== "") {
            $nilai = mysqli_real_escape_string($conn, $nilai);
            $no_int = intval($no);
            $sql = "UPDATE monitoring_amhs SET `$jam_target` = ? WHERE no = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'si', $nilai, $no_int);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header("Location: monitoring_amhs.php?status=success&jam=" . urlencode($jam_target));
    exit;
}

// 2. Ambil Data Master Address
$data_amhs = mysqli_query($conn, "SELECT no, channel_no, address, cid FROM monitoring_amhs ORDER BY no ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Batch AMHS (24 Jam)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card-input { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table-input input { width: 100%; border: 1px solid #dee2e6; text-align: center; font-weight: bold; border-radius: 4px; padding: 5px; }
        .table-input input:focus { border-color: #0d6efd; outline: none; background-color: #f0f7ff; }
        .sticky-top-custom { position: sticky; top: 0; background: white; z-index: 1020; padding: 15px 0; border-bottom: 2px solid #0d6efd; }
    </style>
</head>
<body>

<div class="container py-5">
    <form method="POST">
        <div class="card card-input mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-primary"><i class="fa fa-keyboard me-2"></i>Batch Input Monitoring</h3>
                    <a href="monitoring_amhs.php" class="btn btn-outline-secondary"><i class="fa fa-arrow-left me-1"></i> Kembali</a>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pilih Kolom Laporan (Jam & Tipe):</label>
                        <select name="jam_target" class="form-select form-select-lg border-primary fw-bold" required>
                            <option value="">-- Pilih Jam Pelaporan --</option>
                            
                            <optgroup label="SHIFT PAGI SIANG (02.00 - 12.00 UTC)">
                                <option value="rx_0200">02.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_0200">02.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_0400">04.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_0400">04.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_0600">06.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_0600">06.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_0800">08.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_0800">08.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_1000">10.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_1000">10.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_1200">12.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_1200">12.00 UTC - TRANSMIT (TX)</option>
                            </optgroup>

                            <optgroup label="SHIFT MALAM (14.00 - 24.00 UTC)">
                                <option value="rx_1400">14.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_1400">14.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_1600">16.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_1600">16.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_1800">18.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_1800">18.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_2000">20.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_2000">20.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_2200">22.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_2200">22.00 UTC - TRANSMIT (TX)</option>
                                <option value="rx_2400">24.00 UTC - RECEIVE (RX)</option>
                                <option value="tx_2400">24.00 UTC - TRANSMIT (TX)</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end justify-content-end">
                        <button type="submit" name="save_batch" class="btn btn-primary btn-lg px-5 shadow">
                            <i class="fa fa-save me-2"></i> Simpan Semua Data
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-input border-0 shadow-sm overflow-hidden">
            <table class="table table-hover table-input align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" width="80">No</th>
                        <th width="150">Channel No</th>
                        <th>Address / Station</th>
                        <th class="text-center" width="120">CID</th>
                        <th class="bg-primary text-center" width="250">Input Jumlah Berita</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($data_amhs)): ?>
                    <tr>
                        <td class="text-center text-muted small"><?= $row['no'] ?></td>
                        <td class="fw-bold"><?= $row['channel_no'] ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $row['address'] ?></div>
                        </td>
                        <td class="text-center"><span class="badge bg-light text-dark border"><?= $row['cid'] ?></span></td>
                        <td class="bg-light p-3">
                            <input type="number" name="nilai[<?= $row['no'] ?>]" placeholder="..." min="0">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <button type="submit" name="save_batch" class="btn btn-primary btn-lg px-5 shadow mb-5">
                <i class="fa fa-save me-2"></i> Simpan Semua Data
            </button>
        </div>
    </form>
</div>

</body>
</html>