<?php
include 'koneksi.php';

$pesan = "";

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Cek apakah username sudah dipakai
    $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $pesan = "Username sudah digunakan, silakan pilih username lain.";
    } else {
        // Hash password sebelum disimpan ke database
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php");
            exit;
        } else {
            $pesan = "Registrasi gagal, silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>Registrasi Akun Staf</h3>
        <?php if ($pesan != "") : ?>
            <div class="alert"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="daftar" class="btn btn-primary btn-full">Daftar</button>
        </form>
        <p class="text-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>