<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);

    // Pertama kali tambah → tersedia = jumlah
    $tersedia = $jumlah;

    $stmt = $mysqli->prepare("
        INSERT INTO barang (kode, nama, deskripsi, jumlah, tersedia, lokasi)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('sssiss', $kode, $nama, $deskripsi, $jumlah, $tersedia, $lokasi);

    if ($stmt->execute()) {
        header("Location: index.php?add=success");
        exit;
    } else {
        $error = "Gagal menambah barang: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #ffb3d9;
            box-shadow: 0 0 12px rgba(255, 105, 180, 0.4);
        }

        h2 {
            text-align: center;
            color: #e60073;
        }

        label {
            font-weight: bold;
            color: #cc0066;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ff99c8;
            border-radius: 8px;
            background: #ffe6f2;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #ff4da6;
            background: #ffd6eb;
        }

        button {
            background: #ff4da6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #e60073;
        }

        a {
            color: #e60073;
            font-weight: bold;
        }

        a:hover {
            color: #b30059;
        }

        .error {
            background: #ffb3d9;
            color: #800040;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ff80bf;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Tambah Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Kode Barang</label><br>
            <input type="text" name="kode" required>

            <label>Nama Barang</label><br>
            <input type="text" name="nama" required>

            <label>Deskripsi</label><br>
            <textarea name="deskripsi"></textarea>

            <label>Jumlah</label><br>
            <input type="number" name="jumlah" min="1" required>

            <label>Lokasi</label><br>
            <input type="text" name="lokasi" required>

            <button type="submit">Tambah</button>
        </form>

        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>
