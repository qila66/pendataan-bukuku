
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BukuKu</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #F3F6FB;
            color: #26364A;
        }

        header {
            background: #142B4A;
            color: white;
            padding: 28px 6%;
            box-shadow: 0 5px 20px rgba(20, 43, 74, 0.12);
        }

        .header-content {
            max-width: 1150px;
            margin: auto;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        header p {
            margin: 0;
            color: #D5E1F0;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 35px 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #E7ECF3;
            box-shadow: 0 5px 22px rgba(20, 43, 74, 0.05);
        }

        .welcome-label {
            color: #3978C5;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .welcome h2 {
            color: #142B4A;
            font-size: 25px;
            margin: 0 0 12px;
        }

        .welcome p {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
            margin: 7px 0;
        }

        .role {
            display: inline-block;
            padding: 6px 13px;
            background: #E5F0FF;
            color: #245B9A;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h2 {
            color: #142B4A;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .section-heading p {
            color: #8995A5;
            font-size: 13px;
            margin: 0;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border: 1px solid #E7ECF3;
            box-shadow: 0 5px 18px rgba(20, 43, 74, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 24px rgba(20, 43, 74, 0.10);
        }

        .card-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EAF1FA;
            color: #1D4E89;
            border-radius: 11px;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .card h3 {
            color: #142B4A;
            font-size: 17px;
            margin: 0 0 10px;
        }

        .card p {
            color: #7B8798;
            font-size: 13px;
            line-height: 1.6;
            min-height: 42px;
            margin: 0 0 20px;
        }

        .card a {
            display: inline-block;
            background: #1D4E89;
            color: white;
            padding: 11px 17px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .card a:hover {
            background: #142B4A;
        }

        .logout {
            display: inline-block;
            margin-top: 30px;
            background: #FFF1F0;
            color: #C0392B;
            padding: 12px 19px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .logout:hover {
            background: #FCE1DF;
        }

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #929EAE;
            font-size: 12px;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            header {
                padding: 23px 20px;
            }

            header h1 {
                font-size: 20px;
                line-height: 1.4;
            }

            .container {
                padding: 25px 15px;
            }

            .welcome {
                padding: 23px 20px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 22px;
            }

            .card a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-content">
        <h1>BukuKu</h1>
        <p>Sistem Informasi Pendataan Buku Bacaan Pribadi</p>
    </div>
</header>

<div class="container">

    <div class="welcome">
        <div class="welcome-label">Dashboard Pengelolaan</div>

        <h2>
            Selamat Datang, <?php echo htmlspecialchars($nama); ?>!
        </h2>

        <p>
            Anda login sebagai:
            <span class="role">
                <?php echo ucfirst(htmlspecialchars($role)); ?>
            </span>
        </p>

        <p>
            Selamat datang di BukuKu. Kelola dan pantau koleksi
            buku bacaan pribadi Anda dengan mudah.
        </p>
    </div>

    <div class="section-heading">
        <h2>Menu Utama</h2>
        <p>Pilih menu berikut untuk mengelola data BukuKu.</p>
    </div>

    <div class="menu">

        <div class="card">
            <div class="card-icon">📚</div>
            <h3>Data Buku</h3>
            <p>
                Kelola koleksi buku bacaan pribadi,
                mulai dari menambah hingga memperbarui data buku.
            </p>
            <a href="buku/">Kelola Buku</a>
        </div>

        <?php if ($role === 'admin') { ?>

        <div class="card">
            <div class="card-icon">📂</div>
            <h3>Kategori Buku</h3>
            <p>
                Kelola kategori buku untuk mengelompokkan
                koleksi berdasarkan jenis bacaan.
            </p>
            <a href="kategori/">Kelola Kategori</a>
        </div>

        <div class="card">
            <div class="card-icon">📊</div>
            <h3>Laporan</h3>
            <p>
                Lihat ringkasan dan laporan data koleksi
                buku bacaan pribadi.
            </p>
            <a href="laporan/">Lihat Laporan</a>
        </div>

        <?php } ?>

    </div>

    <a class="logout"
       href="auth/logout.php"
       onclick="return confirm('Apakah Anda yakin ingin logout?')">
        Logout
    </a>

</div>

<footer>
    © 2026 BukuKu. Sistem Informasi Pendataan Buku Bacaan Pribadi.
</footer>

</body>
</html>
