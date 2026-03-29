<?php
session_start();
include 'koneksi.php';

// Sesuaikan $conn dengan variabel di koneksi.php Anda
$db = isset($conn) ? $conn : $koneksi;

if (isset($_POST['kirim']) || isset($_POST['simpan_draft'])) {
    $unit_asal = mysqli_real_escape_string($db, $_POST['unit_asal']);
    $unit_tujuan = mysqli_real_escape_string($db, $_POST['unit_tujuan']);
    $subject = mysqli_real_escape_string($db, $_POST['subject_callsign']);
    $pesan = mysqli_real_escape_string($db, $_POST['isi_pesan']);
    
    // Tentukan status folder
    $status_folder = isset($_POST['simpan_draft']) ? 'Draft' : 'Sent';
    
    $attachment_name = "";

    // Proses Attachment (Max 2MB)
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $target_dir = "uploads/";
        // Buat folder jika belum ada
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_extension = pathinfo($_FILES["attachment"]["name"], PATHINFO_EXTENSION);
        $file_name = time() . '_' . rand(100,999) . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        if ($_FILES['attachment']['size'] <= 2097152) { // 2MB
            move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file);
            $attachment_name = $file_name;
        }
    }

    // Validasi minimal
    if (empty($unit_asal) || empty($unit_tujuan) || empty($subject) || empty($pesan)) {
        die('Semua field wajib diisi.');
    }

    // Insert ke Database dengan prepared statement
    $stmt = mysqli_prepare($db, "INSERT INTO live_coordination (unit_asal, unit_tujuan, subject_callsign, isi_pesan, attachment, status_folder, waktu_input) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, 'ssssss', $unit_asal, $unit_tujuan, $subject, $pesan, $attachment_name, $status_folder);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        // Redirect balik ke folder yang sesuai
        header("Location: coordination.php?folder=" . ($status_folder == 'Sent' ? 'Inbox' : 'Draft'));
        exit();
    } else {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        die("Gagal simpan ke database: " . $err);
    }
}
?>