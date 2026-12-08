
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Khusus Admin yang boleh mengakses halaman kategori
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include '../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku | BukuKu</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F3F6FB;
            color: #26364A;
            padding: 35px 20px;
        }

        .header {
            max-width: 1100px;
            margin: 0 auto 25px;
            padding: 23px 30px;
            background: #142B4A;
            color: white;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(20, 43, 74, 0.12);
        }

        .header h1 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .header p {
            color: #D5E1F0;
            font-size: 13px;
        }

        .breadcrumb {
            max-width: 1100px;
            margin: 0 auto 22px;
            color: #758399;
            font-size: 13px;
        }

        .breadcrumb a {
            color: #3978C5;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px;
            background: white;
            border: 1px solid #E7ECF3;
            border-radius: 15px;
            box-shadow: 0 5px 22px rgba(20, 43, 74, 0.06);
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .content-heading h2 {
            color: #142B4A;
            font-size: 21px;
            margin-bottom: 7px;
        }

        .content-heading p {
            color: #7B8798;
            font-size: 13px;
        }

        .tambah {
            display: inline-block;
            background: #1D4E89;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .tambah:hover {
            background: #142B4A;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E7ECF3;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 550px;
            border-collapse: collapse;
        }

        th {
            background: #142B4A;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #EAEFF5;
            color: #46566B;
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #F7F9FC;
        }

        .nomor {
            width: 70px;
            text-align: center;
        }

        .aksi {
            white-space: nowrap;
        }

        a.edit, a.hapus {
            display: inline-block;
            padding: 7px 12px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 5px;
            transition: 0.2s;
        }

        a.edit {
            background: #3978C5;
        }

        a.edit:hover {
            background: #1D4E89;
        }

        a.hapus {
            background: #D9534F;
        }

        a.hapus:hover {
            background: #B93632;
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #8995A5;
        }

        .kembali {
            display: inline-block;
            margin-top: 23px;
            color: #3978C5;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .kembali:hover {
            color: #142B4A;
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
                padding: 20px 15px;
            }

            .content-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .tambah {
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
    <a href="../index.php">Dashboard</a> / Kategori Buku
</div>

<div class="container">

    <div class="content-heading">
        <div>
            <h2>Kategori Buku</h2>
            <p>Kelola daftar kategori buku bacaan pribadi.</p>
        </div>

        <a href="tambah.php" class="tambah">
            + Tambah Kategori
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th class="nomor">No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_assoc($query)) {
                ?>
                    <tr>
                        <td class="nomor">
                            <?php echo $no++; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['nama_kategori']); ?>
                        </td>

                        <td class="aksi">
                            <a class="edit"
                               href="edit.php?id=<?php echo $data['id_kategori']; ?>">
                                Edit
                            </a>

                            <a class="hapus"
                               href="hapus.php?id=<?php echo $data['id_kategori']; ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="3" class="kosong">
                            Belum ada kategori buku.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="../index.php" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>

<div class="footer">
    © 2026 BukuKu. Sistem Informasi Pendataan Buku Bacaan Pribadi.
</div>

</body>
</html>
