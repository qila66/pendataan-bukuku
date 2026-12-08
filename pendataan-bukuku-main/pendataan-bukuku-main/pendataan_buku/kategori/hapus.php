
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Khusus Admin yang boleh menghapus kategori
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

$id_kategori = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data kategori
$query = mysqli_query($conn, "
    SELECT * FROM kategori
    WHERE id_kategori = '$id_kategori'
");

$kategori = mysqli_fetch_assoc($query);

if (!$kategori) {
    echo "Kategori tidak ditemukan.";
    exit;
}

$pesan = "";

// Memproses penghapusan
if (isset($_POST['hapus'])) {

    // Memeriksa apakah kategori masih digunakan oleh buku
    $cek = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM buku
        WHERE id_kategori = '$id_kategori'
    ");

    $data = mysqli_fetch_assoc($cek);

    if ($data['total'] > 0) {
        $pesan = "Kategori tidak dapat dihapus karena masih digunakan oleh data buku.";
    } else {
        $hapus = mysqli_query($conn, "
            DELETE FROM kategori
            WHERE id_kategori = '$id_kategori'
        ");

        if ($hapus) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menghapus kategori.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Kategori</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #263b5e;
        }

        button {
            background: #dc3545;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            margin-left: 10px;
            text-decoration: none;
            color: #263b5e;
        }

        .pesan {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Hapus Kategori Buku</h2>

    <p>Apakah kamu yakin ingin menghapus kategori:</p>

    <strong>
        <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
    </strong>

    <?php if ($pesan != "") { ?>
        <p class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </p>
    <?php } ?>

    <form method="POST">
        <br>

        <button type="submit" name="hapus">
            Ya, Hapus
        </button>

        <a href="index.php">Batal</a>
    </form>

</div>

</body>
</html>
