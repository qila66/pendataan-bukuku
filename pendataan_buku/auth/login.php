
<?php
session_start();
include '../config/koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BukuKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f6fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            color: #172b4d;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(20, 43, 74, 0.13);
        }

        /* PANEL KIRI */

        .brand-panel {
            position: relative;
            overflow: hidden;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background: linear-gradient(145deg, #102440, #173d69 65%, #1e5790);
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            right: -150px;
            top: -130px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 50%;
            left: -140px;
            bottom: -100px;
        }

        .brand-content,
        .brand-footer,
        .brand-logo {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 13px;
            font-size: 24px;
        }

        .brand-content {
            margin-top: 45px;
        }

        .eyebrow {
            color: #a9c9f5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .brand-content h1 {
            font-family: Georgia, serif;
            font-size: clamp(35px, 4vw, 49px);
            line-height: 1.2;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .brand-content p {
            max-width: 370px;
            color: #d2deee;
            font-size: 15px;
            line-height: 1.9;
        }

        .book-illustration {
            display: flex;
            align-items: end;
            justify-content: center;
            gap: 12px;
            height: 155px;
            margin-top: 30px;
        }

        .book {
            width: 72px;
            border-radius: 5px 10px 10px 5px;
            box-shadow: 8px 10px 20px rgba(0,0,0,0.18);
            position: relative;
            border-left: 6px solid rgba(0,0,0,0.13);
        }

        .book::after {
            content: "";
            position: absolute;
            width: 35px;
            height: 2px;
            background: rgba(255,255,255,0.5);
            top: 25px;
            left: 15px;
            box-shadow: 0 7px rgba(255,255,255,0.3);
        }

        .book-one {
            height: 115px;
            background: #d5a96b;
            transform: rotate(-8deg);
        }

        .book-two {
            height: 145px;
            background: #376ca5;
            transform: rotate(3deg);
        }

        .book-three {
            height: 125px;
            background: #e5eaf2;
            transform: rotate(8deg);
        }

        .book-four {
            height: 105px;
            background: #7396a9;
            transform: rotate(12deg);
        }

        .brand-footer {
            color: #b8cce3;
            font-size: 12px;
            margin-top: 35px;
        }

        /* PANEL KANAN */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 50px;
        }

        .form-content {
            width: 100%;
            max-width: 350px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-title {
            color: #3978c5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            color: #142b4a;
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #8290a3;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #344563;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            outline: none;
            background: #fbfcfe;
            color: #172b4d;
            font-size: 14px;
            transition: 0.25s;
        }

        .input-wrapper input::placeholder {
            color: #aab5c4;
        }

        .input-wrapper input:focus {
            border-color: #3978c5;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(57,120,197,0.10);
        }

        .error-message {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 9px;
            color: #b42318;
            background: #fff1f0;
            border: 1px solid #ffd5d2;
            font-size: 13px;
        }

        .login-button {
            width: 100%;
            height: 51px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            color: white;
            background: linear-gradient(100deg, #1d4e89, #3978c5);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(37,99,170,0.20);
            transition: 0.25s;
        }

        .login-button:hover {
            background: linear-gradient(100deg, #173e70, #2865ad);
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(37,99,170,0.25);
        }

        .form-note {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #edf0f5;
            text-align: center;
            color: #98a4b5;
            font-size: 12px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 760px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                max-width: 470px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 30px;
                min-height: 290px;
            }

            .brand-content {
                margin-top: 30px;
            }

            .brand-content h1 {
                font-size: 32px;
            }

            .brand-content p {
                font-size: 13px;
            }

            .book-illustration {
                display: none;
            }

            .brand-footer {
                margin-top: 25px;
            }

            .form-panel {
                padding: 38px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="brand-panel">

        <div class="brand-logo">
            <div class="logo-icon">📚</div>
            <span>BukuKu</span>
        </div>

        <div class="brand-content">
            <div class="eyebrow">PERSONAL BOOK MANAGEMENT</div>

            <h1>Setiap Buku<br>Memiliki Cerita.</h1>

            <p>
                Kelola koleksi buku pribadi, catat perjalanan membaca,
                dan simpan semua informasi buku dalam satu tempat.
            </p>

            <div class="book-illustration">
                <div class="book book-one"></div>
                <div class="book book-two"></div>
                <div class="book book-three"></div>
                <div class="book book-four"></div>
            </div>
        </div>

        <div class="brand-footer">
            Sistem Informasi Pendataan Buku Bacaan Pribadi
        </div>

    </section>

    <section class="form-panel">

        <div class="form-content">

            <div class="form-heading">
                <div class="small-title">SELAMAT DATANG</div>
                <h2>Masuk ke BukuKu</h2>
                <p>
                    Silakan masukkan username dan password
                    untuk melanjutkan ke sistem.
                </p>
            </div>

            <?php if ($error != ""): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" name="login" class="login-button">
                    Masuk ke Sistem
                </button>

            </form>

            <div class="form-note">
                © 2026 BukuKu<br>
                Sistem Pendataan Buku Pribadi
            </div>

        </div>

    </section>

</div>

</body>
</html>
