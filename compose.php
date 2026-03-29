<?php 
include 'koneksi.php';
session_start();

if (isset($_POST['kirim'])) {
    $pengirim = $_SESSION['id_user']; // Ambil dari session login
    $unit_tujuan = $_POST['unit_tujuan'];
    $callsign = $_POST['callsign'];
    $pesan = $_POST['isi_pesan'];

    // Query simpan pesan
    $query = "INSERT INTO pesan_koordinasi (id_pengirim, unit_tujuan, subject_callsign, isi_pesan, status_pesan) 
              VALUES ('$pengirim', '$unit_tujuan', '$callsign', '$pesan', 'Unprocessed')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pesan Terkirim!'); window.location='coordination.php';</script>";
    }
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