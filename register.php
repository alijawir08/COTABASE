<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $nama = $_POST['nama_lengkap'];
    $unit = $_POST['unit'];

    // Validasi input
    if (empty($username) || empty($_POST['password']) || empty($nama) || empty($unit)) {
        $msg = 'Harap lengkapi semua field.';
    } else {
        // Cek apakah sudah ada username
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = 'Username sudah terdaftar.';
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, unit) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $username, $password, $nama, $unit);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
                exit;
            } else {
                $msg = 'Gagal mendaftar: ' . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Cotabase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container card shadow-sm p-4" style="max-width: 450px;">
        <h3 class="text-center mb-4">Daftar Akun</h3>
        <?php if (!empty($msg)): ?>
            <div class="alert alert-warning small"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Unit</label>
                <select name="unit" class="form-select" required>
                    <option value="">-- Pilih Unit --</option>
                    <option value="PEJABAT KANTOR PUSAT">PEJABAT KANTOR PUSAT</option>
                    <option value="MANAGER KOMPEN">MANAGER KOMPEN</option>
                    <option value="ATS-RO">ATS-RO</option>
                    <option value="FIC/AFIS/ADJACENT UNIT UNDER FIR JAKARTA">FIC/AFIS/ADJACENT UNIT UNDER FIR JAKARTA</option>
                    <option value="AF STATION UNDER JAKARTA">AF STATION UNDER JAKARTA</option>
                    <option value="FDO">FDO</option>
                </select>
            </div>
            <button type="submit" name="register" class="btn btn-success w-100">Daftar Sekarang</button>
            <p class="text-center mt-3 small">Sudah punya akun? <a href="login.php" class="text-decoration-none">Login</a></p>
        </form>
    </div>
</body>
</html>