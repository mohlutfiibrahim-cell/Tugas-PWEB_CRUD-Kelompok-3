<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['masuk'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Cocokkan password dengan hash di database
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true); // Mencegah session fixation
        $_SESSION['login'] = $u['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>Login Aplikasi Mahasiswa</h3>
        <?php if ($error != "") : ?>
            <div class="alert"><?= htmlspecialchars($error); ?></div>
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
            <button type="submit" name="masuk" class="btn btn-primary btn-full">Login</button>
        </form>
        <p class="text-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>