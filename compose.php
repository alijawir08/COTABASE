<?php 
include 'koneksi.php';
session_start();

if (isset($_POST['kirim'])) {
    $pengirim = $_SESSION['id_user'] ?? null;
    $unit_tujuan = trim($_POST['unit_tujuan']);
    $callsign = trim($_POST['callsign']);
    $pesan = trim($_POST['isi_pesan']);

    if (!$pengirim || !$unit_tujuan || !$callsign || !$pesan) {
        echo "<script>alert('Silakan lengkapi semua field.'); window.history.back();</script>";
        exit;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO pesan_koordinasi (id_pengirim, unit_tujuan, subject_callsign, isi_pesan, status_pesan) VALUES (?, ?, ?, ?, 'Unprocessed')");
    mysqli_stmt_bind_param($stmt, 'isss', $pengirim, $unit_tujuan, $callsign, $pesan);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Pesan Terkirim!'); window.location='coordination.php';</script>";
        exit;
    }
    mysqli_stmt_close($stmt);
    echo "<script>alert('Gagal kirim pesan. Coba ulang.'); window.history.back();</script>";
}
?>

<form method="POST" class="p-3">
    <div class="mb-3">
        <label>Unit Tujuan</label>
        <select name="unit_tujuan" class="form-select">
            <option value="FIC Jakarta">FIC Jakarta</option>
            <option value="Web Flight Plan">Web Flight Plan</option>
            <option value="AMHS">AMHS Comm Centre</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Callsign / Subject</label>
        <input type="text" name="callsign" class="form-control" placeholder="Contoh: GIA123">
    </div>
    <div class="mb-3">
        <label>Isi Koordinasi</label>
        <textarea name="isi_pesan" class="form-control" rows="4"></textarea>
    </div>
    <button type="submit" name="kirim" class="btn btn-primary">Kirim Koordinasi</button>
</form>