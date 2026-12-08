
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Khusus Admin yang boleh mengedit kategori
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

// Proses perubahan kategori
if (isset($_POST['simpan'])) {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori == "") {
        $pesan = "Nama kategori tidak boleh kosong.";
    } else {
        // Memeriksa nama kategori yang sama
        $cek = mysqli_query($conn, "
            SELECT * FROM kategori
            WHERE nama_kategori = '$nama_kategori'
            AND id_kategori != '$id_kategori'
        ");

        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Nama kategori sudah tersedia.";
        } else {
            $update = mysqli_query($conn, "
                UPDATE kategori
                SET nama_kategori = '$nama_kategori'
                WHERE id_kategori = '$id_kategori'
            ");

            if ($update) {
                header("Location: index.php");
                exit;
            } else {
                $pesan = "Gagal mengubah kategori.";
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
    <title>Edit Kategori Buku | BukuKu</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F3F6FB;
            color: #26364A;
            padding: 35px 20px;
        }

        .header {
            max-width: 1100px;
            margin: 0 auto 35px;
            background: #142B4A;
            color: white;
            padding: 23px 30px;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(20, 43, 74, 0.12);
        }

        .header h1 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .header p {
            font-size: 13px;
            color: #D5E1F0;
        }

        .breadcrumb {
            max-width: 1100px;
            margin: 0 auto 22px;
            font-size: 13px;
            color: #758399;
        }

        .breadcrumb a {
            color: #3978C5;
            text-decoration: none;
        }

        .container {
            max-width: 560px;
            margin: 0 auto;
            background: white;
            padding: 32px;
            border-radius: 15px;
            box-shadow: 0 5px 22px rgba(20, 43, 74, 0.06);
            border: 1px solid #E7ECF3;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            color: #142B4A;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: #7B8798;
            font-size: 13px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #26364A;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #D9E1EC;
            border-radius: 8px;
            font-size: 14px;
            color: #26364A;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #3978C5;
            box-shadow: 0 0 0 3px rgba(57, 120, 197, 0.12);
        }

        .pesan {
            background: #FFF1F0;
            color: #C0392B;
            border: 1px solid #F5C6C2;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .button-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        button {
            background: #1D4E89;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #142B4A;
        }

        .btn-cancel {
            display: inline-block;
            padding: 12px 20px;
            background: #EDF1F6;
            color: #526176;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            background: #E0E7F0;
        }

        .footer {
            max-width: 1100px;
            margin: 30px auto 0;
            text-align: center;
            color: #929EAE;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 14px;
            }

            .header {
                padding: 20px;
            }

            .container {
                padding: 23px 20px;
            }

            .button-group {
                flex-direction: column;
                align-items: stretch;
            }

            button, .btn-cancel {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>BukuKu</h1>
    <p>Sistem Informasi Pendataan Buku Bacaan Pribadi</p>
</div>

<div class="breadcrumb">
    <a href="../index.php">Dashboard</a> /
    <a href="index.php">Kategori Buku</a> /
    Edit Kategori
</div>

<div class="container">

    <div class="form-heading">
        <h2>Edit Kategori Buku</h2>
        <p>Perbarui nama kategori buku sesuai kebutuhan Anda.</p>
    </div>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label for="nama_kategori">Nama Kategori</label>

        <input
            type="text"
            id="nama_kategori"
            name="nama_kategori"
            value="<?php
                echo htmlspecialchars(
                    $_POST['nama_kategori'] ?? $kategori['nama_kategori']
                );
            ?>"
            placeholder="Masukkan nama kategori"
            required
        >

        <div class="button-group">
            <button type="submit" name="simpan">
                Simpan Perubahan
            </button>

            <a href="index.php" class="btn-cancel">Batal</a>
        </div>

    </form>

</div>

<div class="footer">
    © 2026 BukuKu. Sistem Informasi Pendataan Buku Bacaan Pribadi.
</div>

</body>
</html>
