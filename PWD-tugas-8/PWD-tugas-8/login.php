
<?php
require_once 'config.php';

// Jika sudah login, masuk ke halaman utama
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Mencari akun berdasarkan username
    $sql = "SELECT * FROM users WHERE username = ?";
    $query = $koneksi->prepare($sql);
    $query->execute([$username]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    // Memeriksa password
    if ($user && password_verify($password, $user['password'])) {

        // Membuat session pengguna
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
</head>
<body>

    <h2>LOGIN PERPUSTAKAAN</h2>

    <?php if ($pesan): ?>
        <p><?= aman($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <p>Belum punya akun?
        <a href="register.php">Register di sini</a>
    </p>

</body>
</html>
