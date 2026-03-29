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
if ($action == 'trash' || $action == 'restore') {
    $new_folder = ($action == 'trash') ? 'Trash' : 'Sent';
    $stmt = mysqli_prepare($db, "UPDATE live_coordination SET status_folder = ? WHERE id_coord = ?");
    mysqli_stmt_bind_param($stmt, 'si', $new_folder, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

} elseif ($action == 'delete') {
    // Hapus file fisik jika ada
    $stmt = mysqli_prepare($db, "SELECT attachment FROM live_coordination WHERE id_coord = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $attachment);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if (!empty($attachment)) {
        $path = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . basename($attachment);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $stmt = mysqli_prepare($db, "DELETE FROM live_coordination WHERE id_coord = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    die("Aksi tidak valid.");
}

// 6. Finalisasi
$redirect = ($action == 'delete') ? 'Trash' : $current_folder;
header("Location: coordination.php?folder=" . urlencode($redirect));
exit;
?>