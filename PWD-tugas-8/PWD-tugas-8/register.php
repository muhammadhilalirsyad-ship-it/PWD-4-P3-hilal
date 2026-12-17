
<?php
require_once 'config.php';

// Jika sudah login, langsung masuk ke halaman utama
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama!";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
    } else {

        // Mengecek apakah username sudah digunakan
        $cek = $koneksi->prepare(
            "SELECT id FROM users WHERE username = ?"
        );
        $cek->execute([$username]);

        if ($cek->fetch()) {
            $pesan = "Username sudah digunakan!";
        } else {

            // Mengamankan password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Menyimpan akun ke database
            $sql = "INSERT INTO users (nama, username, password)
                    VALUES (?, ?, ?)";

            $query = $koneksi->prepare($sql);
            $query->execute([
                $nama,
                $username,
                $password_hash
            ]);

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Perpustakaan</title>
</head>
<body>

    <h2>REGISTER AKUN</h2>

    <?php if ($pesan): ?>
        <p><?= aman($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password" name="konfirmasi" required><br><br>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <p>Sudah punya akun?
        <a href="login.php">Login di sini</a>
    </p>

</body>
</html>
