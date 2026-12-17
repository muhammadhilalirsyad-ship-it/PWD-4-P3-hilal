

<?php
require_once 'config.php';

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


// CREATE: Menambahkan buku
if (isset($_POST['tambah'])) {
    $sql = "INSERT INTO buku
            (kode_buku, judul, penulis, penerbit, tahun_terbit, edisi, stok)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $query = $koneksi->prepare($sql);
    $query->execute([
        $_POST['kode_buku'],
        $_POST['judul'],
        $_POST['penulis'],
        $_POST['penerbit'],
        $_POST['tahun_terbit'],
        $_POST['edisi'],
        $_POST['stok']
    ]);

    header("Location: index.php");
    exit;
}

// UPDATE: Memperbarui data buku
if (isset($_POST['update'])) {
    $sql = "UPDATE buku SET
            kode_buku=?, judul=?, penulis=?, penerbit=?,
            tahun_terbit=?, edisi=?, stok=?
            WHERE id=?";

    $query = $koneksi->prepare($sql);
    $query->execute([
        $_POST['kode_buku'],
        $_POST['judul'],
        $_POST['penulis'],
        $_POST['penerbit'],
        $_POST['tahun_terbit'],
        $_POST['edisi'],
        $_POST['stok'],
        $_POST['id']
    ]);

    header("Location: index.php");
    exit;
}

// DELETE: Menghapus buku
if (isset($_POST['hapus'])) {
    $query = $koneksi->prepare("DELETE FROM buku WHERE id=?");
    $query->execute([$_POST['id']]);

    header("Location: index.php");
    exit;
}

// Mengambil data buku yang akan diedit
$edit = null;

if (isset($_GET['edit'])) {
    $query = $koneksi->prepare("SELECT * FROM buku WHERE id=?");
    $query->execute([$_GET['edit']]);
    $edit = $query->fetch(PDO::FETCH_ASSOC);
}

// READ: Menampilkan seluruh data buku
$query = $koneksi->query("SELECT * FROM buku ORDER BY id DESC");
$buku = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #1e293b;
            text-align: center;
        }

        .deskripsi {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px #00000010;
        }

        h2 {
            color: #334155;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            margin-top: 7px;
        }

        button, .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .tambah {
            background: #2563eb;
            margin-top: 15px;
        }

        .edit {
            background: #eab308;
            color: black;
        }

        .hapus {
            background: #dc2626;
        }

        .batal {
            background: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        tr:hover {
            background: #f8fafc;
        }

        .aksi {
            display: flex;
            gap: 5px;
        }

        @media(max-width: 700px) {
            body {
                padding: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>PERPUSTAKAAN DIGITAL</h1>

<div style="display:flex; justify-content:space-between;
            align-items:center; margin-bottom:20px;">

    <p>
        Selamat Datang,
        <b><?= aman($_SESSION['nama']) ?></b>
    </p>

    <a href="logout.php"
       style="background:#dc2626; color:white;
       padding:10px 15px; text-decoration:none;
       border-radius:5px;"
       onclick="return confirm('Yakin ingin logout?')">

        Logout

    </a>

</div>

    <p class="deskripsi">
        Sistem Pengelolaan Data Buku Menggunakan Konsep CRUD
    </p>

    <!-- FORM CREATE DAN UPDATE -->
    <div class="card">

        <h2>
            <?= $edit ? 'Edit Data Buku' : 'Tambah Buku Baru' ?>
        </h2>

        <form method="POST">

            <?php if ($edit): ?>
                <input type="hidden" name="id"
                       value="<?= aman($edit['id']) ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div>
                    <label>Kode Buku</label>
                    <input type="text" name="kode_buku"
                        value="<?= aman($edit['kode_buku'] ?? '') ?>"
                        required>
                </div>

                <div>
                    <label>Judul Buku</label>
                    <input type="text" name="judul"
                        value="<?= aman($edit['judul'] ?? '') ?>"
                        required>
                </div>

                <div>
                    <label>Penulis</label>
                    <input type="text" name="penulis"
                        value="<?= aman($edit['penulis'] ?? '') ?>"
                        required>
                </div>

                <div>
                    <label>Penerbit</label>
                    <input type="text" name="penerbit"
                        value="<?= aman($edit['penerbit'] ?? '') ?>"
                        required>
                </div>

                <div>
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                        value="<?= aman($edit['tahun_terbit'] ?? '') ?>">
                </div>

                <div>
                    <label>Edisi Buku</label>
                    <input type="text" name="edisi"
                        value="<?= aman($edit['edisi'] ?? '') ?>">
                </div>

                <div>
                    <label>Jumlah Stok</label>
                    <input type="number" name="stok" min="0"
                        value="<?= aman($edit['stok'] ?? 0) ?>"
                        required>
                </div>

            </div>

            <?php if ($edit): ?>

                <button type="submit" name="update" class="tambah">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn batal">
                    Batal
                </a>

            <?php else: ?>

                <button type="submit" name="tambah" class="tambah">
                    + Tambahkan Buku
                </button>

            <?php endif; ?>

        </form>
    </div>

    <!-- READ -->
    <div class="card">

        <h2>Daftar Buku Perpustakaan</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($buku) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($buku as $data): ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= aman($data['kode_buku']) ?></td>
                            <td><?= aman($data['judul']) ?></td>
                            <td><?= aman($data['penulis']) ?></td>
                            <td><?= aman($data['penerbit']) ?></td>
                            <td><?= aman($data['tahun_terbit']) ?></td>
                            <td><?= aman($data['edisi']) ?></td>
                            <td><?= aman($data['stok']) ?></td>

                            <td>
                                <div class="aksi">

                                    <a class="btn edit"
                                       href="index.php?edit=<?= aman($data['id']) ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                        <input type="hidden" name="id"
                                            value="<?= aman($data['id']) ?>">

                                        <button type="submit"
                                            name="hapus" class="hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Belum ada data buku.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>

//CREATE DATABASE perpustakaan;

USE perpustakaan;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(20) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit INT,
    edisi VARCHAR(50),
    stok INT NOT NULL DEFAULT 0
);

//INSERT INTO buku
(kode_buku, judul, penulis, penerbit, tahun_terbit, edisi, stok)
VALUES
('BK001', 'Pemrograman PHP', 'Budi Raharjo', 'Informatika', 2023, 'Edisi 1', 10),
('BK002', 'Basis Data', 'Abdul Kadir', 'Andi Publisher', 2022, 'Edisi 2', 15),
('BK003', 'Algoritma Pemrograman', 'Rosa A.S', 'Informatika', 2024, 'Edisi 1', 8);