<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

// Pastikan parameter ID ada
if (!isset($_GET['id'])) {
    header("Location: index.php?delete=invalid");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data barang berdasarkan kolom: id
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$barang = $result->fetch_assoc();

if (!$barang) {
    header("Location: index.php?delete=notfound");
    exit;
}

// Jika tombol hapus ditekan
if (isset($_POST['hapus'])) {
    $del = $mysqli->prepare("DELETE FROM barang WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();

    header("Location: index.php?delete=success");
    exit;
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Konfirmasi Hapus Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 80px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #ffb3d9;
            box-shadow: 0 0 12px rgba(255, 105, 180, 0.4);
            text-align: center;
        }

        h2 {
            color: #e60073;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            margin: 10px;
        }

        .hapus {
            background: #ff4da6;
            color: white;
        }

        .hapus:hover {
            background: #e60073;
        }

        .batal {
            background: #ffd6eb;
            color: #b30059;
        }

        .batal:hover {
            background: #ffb3d9;
        }

        p {
            color: #880046;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Konfirmasi Hapus</h2>

        <p>Apakah Anda yakin ingin menghapus barang berikut?</p>

        <p><b><?= htmlspecialchars($barang['nama']) ?></b></p>

        <form method="post">
            <button type="submit" name="hapus" class="btn hapus">Ya, Hapus</button>
            <a href="index.php" class="btn batal" style="text-decoration:none; display:inline-block;">Batal</a>
        </form>
    </div>
</body>

</html>
