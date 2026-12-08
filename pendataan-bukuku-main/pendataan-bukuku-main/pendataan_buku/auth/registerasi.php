
<?php
session_start();
require_once "../config/koneksi.php";

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === "" || $username === "" || $password === "" || $konfirmasi === "") {
        $pesan = "Semua kolom wajib diisi!";
        $jenis_pesan = "error";

    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sesuai!";
        $jenis_pesan = "error";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter!";
        $jenis_pesan = "error";

    } else {

        $stmt = mysqli_prepare($conn, 
            "SELECT id_user FROM users WHERE username = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $pesan = "Username sudah digunakan!";
            $jenis_pesan = "error";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "pengguna";

            $insert = mysqli_prepare($conn,
                "INSERT INTO users (nama, username, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert, "ssss",
                $nama, $username, $password_hash, $role
            );

            if (mysqli_stmt_execute($insert)) {
                $pesan = "Registrasi berhasil! Silakan login.";
                $jenis_pesan = "success";
            } else {
                $pesan = "Registrasi gagal. Silakan coba lagi.";
                $jenis_pesan = "error";
            }

            mysqli_stmt_close($insert);
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi BukuKu</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 18px;
    background:
        radial-gradient(circle at top left, rgba(57,120,197,.25), transparent 35%),
        linear-gradient(135deg, #0B1B30, #142B4A 55%, #1D416B);
}

.register-wrapper {
    width: 100%;
    max-width: 470px;
}

.brand {
    text-align: center;
    color: white;
    margin-bottom: 25px;
}

.logo {
    width: 62px;
    height: 62px;
    margin: 0 auto 13px;
    border-radius: 18px;
    background: linear-gradient(135deg, #3978C5, #1D4E89);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 29px;
    font-weight: 800;
    box-shadow: 0 8px 22px rgba(0,0,0,.2);
}

.brand h1 {
    font-size: 27px;
    letter-spacing: .5px;
}

.brand p {
    font-size: 13px;
    color: #C6D5E8;
    margin-top: 7px;
}

.register-card {
    background: #FFFFFF;
    padding: 37px 38px;
    border-radius: 20px;
    box-shadow: 0 20px 55px rgba(0,0,0,.22);
}

.card-heading {
    margin-bottom: 25px;
}

.card-heading h2 {
    color: #142B4A;
    font-size: 23px;
    margin-bottom: 7px;
}

.card-heading p {
    color: #718096;
    font-size: 13px;
    line-height: 1.6;
}

.message {
    padding: 12px 14px;
    border-radius: 9px;
    font-size: 13px;
    margin-bottom: 18px;
    line-height: 1.5;
}

.success {
    background: #E6F7ED;
    color: #166534;
}

.error {
    background: #FEECEC;
    color: #B42318;
}

.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    color: #26364A;
    font-size: 13px;
    font-weight: 650;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #DCE4EF;
    background: #F9FBFE;
    border-radius: 9px;
    font-size: 14px;
    color: #26364A;
    outline: none;
    transition: .2s;
}

input:focus {
    border-color: #3978C5;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(57,120,197,.12);
}

input::placeholder {
    color: #A0AEC0;
}

.password-note {
    color: #8492A6;
    font-size: 11px;
    margin-top: 6px;
}

.btn-register {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(135deg, #1D4E89, #3978C5);
    color: white;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 5px;
    box-shadow: 0 6px 15px rgba(29,78,137,.2);
    transition: .2s;
}

.btn-register:hover {
    transform: translateY(-1px);
    box-shadow: 0 9px 20px rgba(29,78,137,.28);
}

.login-link {
    text-align: center;
    color: #718096;
    font-size: 13px;
    margin-top: 23px;
}

.login-link a {
    color: #1D4E89;
    text-decoration: none;
    font-weight: 700;
}

.login-link a:hover {
    text-decoration: underline;
}

.footer {
    text-align: center;
    color: #B9C9DC;
    font-size: 11px;
    margin-top: 22px;
}

@media(max-width: 480px) {
    .register-card {
        padding: 28px 22px;
    }

    .brand h1 {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<div class="register-wrapper">

    <div class="brand">
        <div class="logo">B</div>
        <h1>BukuKu</h1>
        <p>Sistem Informasi Pendataan Buku Bacaan Pribadi</p>
    </div>

    <div class="register-card">

        <div class="card-heading">
            <h2>Buat Akun Baru</h2>
            <p>Daftarkan akun Anda untuk mulai mengelola koleksi buku pribadi.</p>
        </div>

        <?php if ($pesan !== ""): ?>
            <div class="message <?php echo $jenis_pesan; ?>">
                <?php echo htmlspecialchars($pesan); ?>

                <?php if ($jenis_pesan === "success"): ?>
                    <br><a href="login.php">Silakan login di sini.</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                    autocomplete="name" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username"
                    placeholder="Buat username"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    autocomplete="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    autocomplete="new-password" required>
                <p class="password-note">Gunakan minimal 8 karakter.</p>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi"
                    placeholder="Masukkan ulang password"
                    autocomplete="new-password" required>
            </div>

            <button type="submit" name="daftar" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="login.php">Masuk di sini</a>
        </div>

    </div>

    <div class="footer">
        © 2026 BukuKu. Sistem Pendataan Buku Bacaan Pribadi.
    </div>

</div>

</body>
</html>
