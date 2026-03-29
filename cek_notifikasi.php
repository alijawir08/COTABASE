<?php
include 'koneksi.php';

// Tambahkan header JSON di baris paling atas
header('Content-Type: application/json');

// Pastikan variabel unit ada untuk mencegah error SQL
$unit = isset($_GET['unit']) ? mysqli_real_escape_string($conn, $_GET['unit']) : '';

$response = [
    'total_unprocessed' => 0,
    'is_new' => 0
];

if ($unit != '') {
    // 1. Hitung total unprocessed untuk angka merah di badge
    $sql = "SELECT COUNT(*) as total FROM live_coordination 
            WHERE unit_tujuan = '$unit' AND status_folder = 'Unprocessed'";
    $query = mysqli_query($conn, $sql);
    $res = mysqli_fetch_assoc($query);
    $response['total_unprocessed'] = (int)$res['total'];

    // 2. Cek pesan yang masuk dalam 10 detik terakhir untuk trigger SUARA
    $sql_new = "SELECT COUNT(*) as baru FROM live_coordination 
                WHERE unit_tujuan = '$unit' 
                AND status_folder = 'Unprocessed' 
                AND waktu_input >= NOW() - INTERVAL 10 SECOND";
    $query_new = mysqli_query($conn, $sql_new);
    $res_new = mysqli_fetch_assoc($query_new);
    $response['is_new'] = (int)$res_new['baru'];
}

// Kirim hasil akhir dalam format JSON
echo json_encode($response);