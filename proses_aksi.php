<?php
// 1. Tampilkan Error untuk Debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

// 2. Deteksi Koneksi
$db = isset($conn) ? $conn : (isset($koneksi) ? $koneksi : null);
if (!$db) { die("Koneksi database gagal!"); }

// 3. Tangkap Data dari URL
$action = isset($_GET['action']) ? $_GET['action'] : null;
$id = isset($_GET['id']) ? $_GET['id'] : null;
$current_folder = isset($_GET['current_folder']) ? $_GET['current_folder'] : 'Inbox';

// 4. Deteksi Error Parameter (Jika Kosong)
if (!$action || !$id) {
    echo "<h3>Error Deteksi Parameter:</h3>";
    echo "Aksi: " . ($action ? $action : "KOSONG") . "<br>";
    echo "ID: " . ($id ? $id : "KOSONG") . "<br>";
    echo "<hr>Saran: Pastikan nama kolom di database adalah <b>id_coord</b>.";
    exit;
}

$id = mysqli_real_escape_string($db, $id);

// 5. Eksekusi Aksi
if ($action == 'trash') {
    $sql = "UPDATE live_coordination SET status_folder = 'Trash' WHERE id_coord = '$id'";
} elseif ($action == 'restore') {
    $sql = "UPDATE live_coordination SET status_folder = 'Sent' WHERE id_coord = '$id'";
} elseif ($action == 'delete') {
    // Hapus file fisik jika ada
    $check = mysqli_query($db, "SELECT attachment FROM live_coordination WHERE id_coord = '$id'");
    $data = mysqli_fetch_assoc($check);
    if(!empty($data['attachment'])) { @unlink("uploads/".$data['attachment']); }
    
    $sql = "DELETE FROM live_coordination WHERE id_coord = '$id'";
}

// 6. Finalisasi
if (mysqli_query($db, $sql)) {
    // Kembali ke folder semula
    $redirect = ($action == 'delete') ? 'Trash' : $current_folder;
    header("Location: coordination.php?folder=" . $redirect);
    exit;
} else {
    die("Query Error: " . mysqli_error($db));
}
?>