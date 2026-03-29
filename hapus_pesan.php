<?php
session_start();
include 'koneksi.php';

// 1. Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. PROTEKSI KETAT: Cek apakah yang mengakses adalah Manager
if ($_SESSION['role'] !== 'Manager') {
    // Jika bukan manager, tampilkan pesan peringatan dan tendang balik ke index
    echo "<script>
        alert('AKSES DITOLAK: Anda tidak memiliki izin (Manager Only) untuk menghapus data!');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// 3. Jika lolos verifikasi, ambil ID yang akan dihapus
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Proses hapus dari database
    $query = "DELETE FROM pesan WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data berhasil dihapus.');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($conn) . "');
            window.location.href = 'index.php';
        </script>";
    }
} else {
    // Jika mencoba akses file tanpa ID
    header("Location: index.php");
    exit;
}
?>