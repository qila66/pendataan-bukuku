
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Membatasi akses laporan hanya untuk Admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

// Mengambil ID pengguna yang sedang login
$id_user = (int) $_SESSION['id_user'];

// Menghitung total buku milik pengguna
$query_total = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM buku
    WHERE id_user = '$id_user'
");

$total_buku = mysqli_fetch_assoc($query_total)['total'];

// Menghitung buku yang belum dibaca
$query_belum = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM buku
    WHERE id_user = '$id_user'
    AND status_baca = 'Belum Dibaca'
");

$total_belum = mysqli_fetch_assoc($query_belum)['total'];

// Menghitung buku yang sedang dibaca
$query_sedang = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM buku
    WHERE id_user = '$id_user'
    AND status_baca = 'Sedang Dibaca'
");

$total_sedang = mysqli_fetch_assoc($query_sedang)['total'];

// Menghitung buku yang selesai dibaca
$query_selesai = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM buku
    WHERE id_user = '$id_user'
    AND status_baca = 'Selesai Dibaca'
");

$total_selesai = mysqli_fetch_assoc($query_selesai)['total'];

// Mengambil daftar buku milik pengguna yang sedang login
$query_buku = mysqli_query($conn, "
    SELECT buku.*, kategori.nama_kategori
    FROM buku
    LEFT JOIN kategori
    ON buku.id_kategori = kategori.id_kategori
    WHERE buku.id_user = '$id_user'
    ORDER BY buku.id_buku DESC
");

if (!$query_buku) {
    die("Query laporan gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku | BukuKu</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            background: #F3F6FB;
            color: #26364A;
        }

        .header {
            max-width: 1150px;
            margin: 0 auto 25px;
            padding: 23px 30px;
            background: #142B4A;
            color: white;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(20, 43, 74, 0.12);
        }

        .header h1 {
            font-size: 23px;
            margin: 0 0 7px;
        }

        .header p {
            color: #D5E1F0;
            font-size: 13px;
            margin: 0;
        }

        .breadcrumb {
            max-width: 1150px;
            margin: 0 auto 22px;
            color: #758399;
            font-size: 13px;
        }

        .breadcrumb a {
            color: #3978C5;
            text-decoration: none;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 30px;
            background: white;
            border: 1px solid #E7ECF3;
            border-radius: 15px;
            box-shadow: 0 5px 22px rgba(20, 43, 74, 0.06);
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h2 {
            color: #142B4A;
            font-size: 22px;
            margin: 0 0 9px;
        }

        .heading p {
            color: #7B8798;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin: 25px 0 35px;
        }

        .card {
            padding: 22px;
            background: #142B4A;
            color: white;
            border-radius: 12px;
            min-height: 125px;
            box-shadow: 0 5px 14px rgba(20, 43, 74, 0.08);
        }

        .card:nth-child(2) {
            background: #3978C5;
        }

        .card:nth-child(3) {
            background: #1D4E89;
        }

        .card:nth-child(4) {
            background: #244D66;
        }

        .card h3 {
            margin: 0 0 16px;
            font-size: 13px;
            font-weight: normal;
            color: #E0EAF6;
        }

        .card p {
            margin: 0;
            font-size: 30px;
            font-weight: bold;
        }

        .section-title {
            color: #142B4A;
            font-size: 18px;
            margin: 0 0 17px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E7ECF3;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th {
            padding: 15px 13px;
            background: #142B4A;
            color: white;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #EAEFF5;
            color: #46566B;
            font-size: 13px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #F7F9FC;
        }

        .nomor {
            width: 55px;
            text-align: center;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .belum {
            background: #FFF3D9;
            color: #95630A;
        }

        .sedang {
            background: #E5F0FF;
            color: #245B9A;
        }

        .selesai {
            background: #E2F5EA;
            color: #247747;
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #8995A5;
        }

        .navigasi {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .navigasi a {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-kembali {
            background: #EDF1F6;
            color: #526176;
        }

        .btn-kembali:hover {
            background: #E0E7F0;
        }

        .btn-logout {
            background: #FFF1F0;
            color: #C0392B;
        }

        .btn-logout:hover {
            background: #FCE1DF;
        }

        .btn-cetak {
            background: #1D4E89;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-cetak:hover {
            background: #142B4A;
        }

        .footer {
            max-width: 1150px;
            margin: 30px auto 0;
            text-align: center;
            color: #929EAE;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .ringkasan {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            body {
                padding: 20px 14px;
            }

            .header {
                padding: 20px;
            }

            .container {
                padding: 20px 15px;
            }

            .ringkasan {
                grid-template-columns: 1fr;
            }

            .navigasi {
                flex-direction: column;
                align-items: stretch;
            }

            .navigasi a {
                text-align: center;
            }
        }

        @media print {
            @page {
                size: landscape;
                margin: 15mm;
            }

            body {
                background: white;
                padding: 0;
                color: black;
            }

            .header {
                background: #142B4A !important;
                color: white !important;
                box-shadow: none;
                border-radius: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .container {
                max-width: 100%;
                padding: 0;
                border: none;
                box-shadow: none;
            }

            .breadcrumb,
            .navigasi,
            .footer {
                display: none !important;
            }

            .ringkasan {
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
            }

            .card {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            th, .status {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
                font-size: 11px;
            }

            th, td {
                padding: 9px;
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
    <a href="../index.php">Dashboard</a> / Laporan Buku
</div>

<div class="container">

    <div class="heading">
        <h2>Laporan Data Buku Bacaan Pribadi</h2>
        <p>Berikut adalah ringkasan dan daftar koleksi buku bacaan pribadi Anda.</p>
    </div>

    <div class="ringkasan">

        <div class="card">
            <h3>Total Buku</h3>
            <p><?php echo $total_buku; ?></p>
        </div>

        <div class="card">
            <h3>Belum Dibaca</h3>
            <p><?php echo $total_belum; ?></p>
        </div>

        <div class="card">
            <h3>Sedang Dibaca</h3>
            <p><?php echo $total_sedang; ?></p>
        </div>

        <div class="card">
            <h3>Selesai Dibaca</h3>
            <p><?php echo $total_selesai; ?></p>
        </div>

    </div>

    <h3 class="section-title">Daftar Koleksi Buku</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th class="nomor">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun Terbit</th>
                    <th>Status Baca</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($query_buku) > 0) {
                    while ($data = mysqli_fetch_assoc($query_buku)) {

                        $status_class = '';

                        if ($data['status_baca'] == 'Belum Dibaca') {
                            $status_class = 'belum';
                        } elseif ($data['status_baca'] == 'Sedang Dibaca') {
                            $status_class = 'sedang';
                        } elseif ($data['status_baca'] == 'Selesai Dibaca') {
                            $status_class = 'selesai';
                        }
                ?>

                    <tr>
                        <td class="nomor">
                            <?php echo $no++; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['judul_buku']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['penulis']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['nama_kategori'] ?? '-'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data['tahun_terbit'] ?? '-'); ?>
                        </td>

                        <td>
                            <span class="status <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($data['status_baca']); ?>
                            </span>
                        </td>
                    </tr>

                <?php
                    }
                } else {
                ?>

                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada data buku.
                        </td>
                    </tr>

                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="navigasi">
        <a href="../index.php" class="btn-kembali">
            ← Kembali ke Dashboard
        </a>

        <a href="../auth/logout.php" class="btn-logout">
            Logout
        </a>

        <a href="#" class="btn-cetak"
           onclick="window.print(); return false;">
            Cetak Laporan
        </a>
    </div>

</div>

<div class="footer">
    © 2026 BukuKu. Sistem Informasi Pendataan Buku Bacaan Pribadi.
</div>

</body>
</html>
