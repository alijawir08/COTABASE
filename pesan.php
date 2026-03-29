<?php
session_start();
// Cek apakah sudah login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>

<table class="table">
    <thead>
        <tr>
            <th>Pengirim</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Contoh loop data dari database
        while ($row = mysqli_fetch_assoc($data_pesan)) {
            echo "<tr>";
            echo "<td>{$row['pengirim']}</td>";
            echo "<td>{$row['isi_pesan']}</td>";
            echo "<td>";
            
            // LOGIKA HAK AKSES: Hanya Manager yang melihat tombol hapus
            if ($_SESSION['role'] === 'Manager') {
                echo "<a href='hapus.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
            } else {
                echo "<span class='text-muted small'>Read Only</span>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>