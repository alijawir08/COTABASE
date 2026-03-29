<?php
session_start();

// Hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Redirect kembali ke halaman login
echo "<script>
    alert('Anda telah berhasil keluar.');
    window.location.href = 'login.php';
</script>";
exit;
?>