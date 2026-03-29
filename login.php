<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = true;
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password, unit, nama_lengkap, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $uname, $hash, $unit, $nama, $role);

        if (mysqli_stmt_fetch($stmt)) {
            if (password_verify($password, $hash)) {
                $_SESSION['login'] = true;
                $_SESSION['id_user'] = $id;
                $_SESSION['username'] = $uname;
                $_SESSION['unit'] = $unit;
                $_SESSION['nama'] = $nama;
                $_SESSION['nama_lengkap'] = $nama;
                $_SESSION['role'] = $role;

                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            }
        }
        mysqli_stmt_close($stmt);
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cotabase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); 
            height: 100vh;
        }
        .card { border-radius: 15px; border: none; }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container card shadow-lg p-4" style="max-width: 400px;">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary mb-0">COTABASE</h2>
            <small class="text-muted text-uppercase tracking-widest">Aviation Operational Database</small>
        </div>

        <?php if(isset($error)): ?>
            <div class='alert alert-danger py-2 small text-center'>Username atau Password Salah!</div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 fw-bold shadow-sm">LOG IN</button>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="small text-muted mb-1">Belum memiliki akun operasional?</p>
                <a href="register.php" class="btn btn-outline-secondary btn-sm w-100">Daftar Akun Baru</a>
            </div>
        </form>
    </div>
</body>
</html>