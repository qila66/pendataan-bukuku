
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id_buku = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user = (int) $_SESSION['id_user'];

$query = mysqli_query($conn, "
    SELECT * FROM buku
    WHERE id_buku = '$id_buku'
    AND id_user = '$id_user'
");

$buku = mysqli_fetch_assoc($query);

if (!$buku) {
    echo "Data buku tidak ditemukan.";
    exit;
}

$error = "";

if (isset($_POST['hapus'])) {
    $hapus = mysqli_query($conn, "
        DELETE FROM buku
        WHERE id_buku = '$id_buku'
        AND id_user = '$id_user'
    ");

    if ($hapus) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menghapus data buku: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konfirmasi Hapus | BukuKu</title>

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
    flex-direction: column;
    color: #253858;
}

.header {
    background: linear-gradient(110deg, #102440, #1d4e89);
    padding: 20px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: white;
    box-shadow: 0 4px 15px rgba(16,36,64,0.12);
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 21px;
    font-weight: 700;
}

.brand-icon {
    width: 42px;
    height: 42px;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 22px;
}

.header small {
    color: #d4e2f3;
    font-size: 12px;
}

main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 20px;
}

.confirm-card {
    background: white;
    width: 100%;
    max-width: 490px;
    padding: 38px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(20,43,74,0.08);
    border: 1px solid #edf1f7;
}

.warning-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff1f0;
    color: #d94841;
    font-size: 34px;
}

h1 {
    color: #142b4a;
    font-size: 24px;
    margin-bottom: 12px;
}

.description {
    color: #8290a3;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 24px;
}

.book-info {
    text-align: left;
    background: #f7f9fc;
    border: 1px solid #e8edf4;
    padding: 18px;
    border-radius: 11px;
    margin-bottom: 25px;
}

.book-info span {
    display: block;
    color: #8290a3;
    font-size: 12px;
    margin-bottom: 7px;
}

.book-info strong {
    display: block;
    color: #17365f;
    font-size: 16px;
    overflow-wrap: anywhere;
}

.warning-note {
    font-size: 12px;
    color: #b45309;
    background: #fff8e9;
    padding: 11px;
    border-radius: 8px;
    margin-bottom: 24px;
    line-height: 1.6;
}

.error {
    background: #fff1f0;
    color: #b42318;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}

.actions {
    display: flex;
    gap: 12px;
}

.btn {
    flex: 1;
    padding: 13px 15px;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.btn-delete {
    background: #dc4545;
    color: white;
}

.btn-delete:hover {
    background: #bb3030;
    transform: translateY(-1px);
}

.btn-cancel {
    background: #eef2f7;
    color: #52647d;
}

.btn-cancel:hover {
    background: #e1e8f1;
}

footer {
    text-align: center;
    color: #a0acbb;
    font-size: 12px;
    padding: 20px;
}

@media(max-width: 480px) {
    .header {
        padding: 16px 20px;
    }

    .confirm-card {
        padding: 28px 20px;
    }

    .actions {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<header class="header">
    <div class="brand">
        <div class="brand-icon">📚</div>
        <span>BukuKu</span>
    </div>
    <small>Sistem Pendataan Buku Pribadi</small>
</header>

<main>
    <div class="confirm-card">

        <div class="warning-icon">!</div>

        <h1>Konfirmasi Hapus Buku</h1>

        <p class="description">
            Apakah kamu yakin ingin menghapus buku ini dari
            koleksi pribadi? Tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="book-info">
            <span>Judul buku yang akan dihapus</span>
            <strong>
                <?php echo htmlspecialchars($buku['judul_buku'], ENT_QUOTES, 'UTF-8'); ?>
            </strong>
        </div>

        <div class="warning-note">
            Perhatian: Data buku yang sudah dihapus tidak dapat dikembalikan.
        </div>

        <?php if ($error != ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="actions">
                <a href="index.php" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" name="hapus" class="btn btn-delete">
                    Ya, Hapus Buku
                </button>
            </div>
        </form>

    </div>
</main>

<footer>
    © 2026 BukuKu. Sistem Pendataan Buku Pribadi.
</footer>

</body>
</html>
