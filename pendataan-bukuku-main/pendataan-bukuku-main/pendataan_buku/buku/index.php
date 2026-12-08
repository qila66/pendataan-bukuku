
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$id_user = (int) $_SESSION['id_user'];

$query = mysqli_query($conn, "
    SELECT buku.*, kategori.nama_kategori
    FROM buku
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
    WHERE buku.id_user = '$id_user'
    ORDER BY buku.id_buku DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku | BukuKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #F3F6FB;
            margin: 0;
            padding: 35px;
            color: #26364B;
        }

        .container {
            max-width: 1450px;
            margin: auto;
        }

        .header {
            background: linear-gradient(120deg, #102440, #1D4E89);
            color: white;
            padding: 30px 35px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(16, 36, 64, 0.12);
        }

        .header .brand {
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #B9D4F5;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 27px;
            margin: 0 0 9px;
            font-weight: 700;
        }

        .header p {
            margin: 0;
            color: #D8E6F7;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 28px;
            border-radius: 15px;
            box-shadow: 0 5px 22px rgba(31, 54, 82, 0.06);
            border: 1px solid #E8EDF5;
        }

        .content-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 23px;
        }

        .content-top h2 {
            color: #142B4A;
            font-size: 20px;
            margin: 0 0 6px;
        }

        .content-top p {
            color: #8290A3;
            font-size: 13px;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-tambah {
            background: #1D4E89;
            color: white;
        }

        .btn-tambah:hover {
            background: #143B6B;
            transform: translateY(-1px);
        }

        .alert {
            background: #E9F8EF;
            color: #247647;
            border: 1px solid #C8EBD5;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E8EDF5;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 1350px;
            border-collapse: collapse;
        }

        th {
            background: #142B4A;
            color: white;
            padding: 15px 13px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #EDF1F6;
            color: #526176;
            font-size: 13px;
            vertical-align: top;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #F7F9FC;
        }

        .nomor {
            color: #8A98AA;
            font-weight: 600;
        }

        .judul {
            color: #1C3555;
            font-weight: 600;
            min-width: 160px;
        }

        .isbn {
            white-space: nowrap;
            min-width: 130px;
        }

        .catatan {
            min-width: 220px;
            max-width: 300px;
            white-space: normal;
            overflow-wrap: break-word;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-belum {
            background: #FFF4DF;
            color: #A66B12;
        }

        .status-sedang {
            background: #E7F1FF;
            color: #2861A0;
        }

        .status-selesai {
            background: #E5F6EC;
            color: #28784A;
        }

        .aksi {
            white-space: nowrap;
            min-width: 115px;
        }

        .aksi a {
            display: inline-block;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 9px;
            border-radius: 6px;
            margin-bottom: 4px;
        }

        .edit {
            background: #E8F1FC;
            color: #245B99;
        }

        .edit:hover {
            background: #D6E7FA;
        }

        .hapus {
            background: #FCEBEC;
            color: #C33E49;
        }

        .hapus:hover {
            background: #F8DADB;
        }

        .kosong {
            text-align: center;
            padding: 35px 15px;
            color: #8996A8;
        }

        .kosong strong {
            display: block;
            color: #526176;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .navigasi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #EDF1F6;
        }

        .kembali {
            background: #EAF0F8;
            color: #24466F;
        }

        .kembali:hover {
            background: #DCE7F4;
        }

        .logout {
            background: #FCEBEC;
            color: #C33E49;
        }

        .logout:hover {
            background: #F8DADB;
        }

        .footer {
            text-align: center;
            color: #9AA6B5;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 650px) {
            body {
                padding: 16px;
            }

            .header {
                padding: 24px 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .content {
                padding: 18px;
            }

            .content-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-tambah {
                width: 100%;
                text-align: center;
            }

            .navigasi {
                align-items: stretch;
                flex-direction: column;
            }

            .navigasi a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="brand">BUKUKU · PERSONAL LIBRARY</div>
        <h1>Data Buku Bacaan Pribadi</h1>
        <p>Kelola dan pantau seluruh koleksi buku bacaan Anda dengan mudah.</p>
    </div>

    <div class="content">

        <div class="content-top">
            <div>
                <h2>Daftar Koleksi Buku</h2>
                <p>Informasi lengkap buku yang tersimpan dalam koleksi pribadi Anda.</p>
            </div>

            <a href="tambah.php" class="btn btn-tambah">
                + Tambah Buku
            </a>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil_edit'): ?>
            <div class="alert">
                ✓ Data buku berhasil diperbarui.
            </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>ISBN</th>
                        <th>Status Baca</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                            $status_class = 'status-belum';

                            if ($data['status_baca'] == 'Sedang Dibaca') {
                                $status_class = 'status-sedang';
                            } elseif ($data['status_baca'] == 'Selesai Dibaca') {
                                $status_class = 'status-selesai';
                            }
                    ?>

                    <tr>
                        <td class="nomor">
                            <?php echo $no++; ?>
                        </td>

                        <td class="judul">
                            <?php echo htmlspecialchars($data['judul_buku']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['penulis']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['nama_kategori'] ?? '-'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['penerbit'] ?? '-'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['tahun_terbit'] ?? '-'); ?>
                        </td>

                        <td class="isbn">
                            <?php
                            echo htmlspecialchars(
                                ($data['isbn'] !== null && $data['isbn'] !== '')
                                ? $data['isbn'] : '-'
                            );
                            ?>
                        </td>

                        <td>
                            <span class="status <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($data['status_baca']); ?>
                            </span>
                        </td>

                        <td class="catatan">
                            <?php
                            echo htmlspecialchars(
                                ($data['catatan'] !== null && $data['catatan'] !== '')
                                ? $data['catatan'] : '-'
                            );
                            ?>
                        </td>

                        <td class="aksi">
                            <a class="edit"
                               href="edit.php?id=<?php echo $data['id_buku']; ?>">
                                Edit
                            </a>

                            <a class="hapus"
                               href="hapus.php?id=<?php echo $data['id_buku']; ?>"
                               onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                    ?>

                    <tr>
                        <td colspan="10" class="kosong">
                            <strong>Belum ada data buku</strong>
                            Silakan tambahkan buku untuk mulai mengelola koleksi pribadi Anda.
                        </td>
                    </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="navigasi">
            <a href="../index.php" class="btn kembali">
                ← Kembali ke Dashboard
            </a>

            <a href="../auth/logout.php"
               class="btn logout"
               onclick="return confirm('Yakin ingin logout?')">
                Logout
            </a>
        </div>

    </div>

    <div class="footer">
        © 2026 BukuKu · Sistem Informasi Pendataan Buku Bacaan Pribadi
    </div>

</div>

</body>
</html>
