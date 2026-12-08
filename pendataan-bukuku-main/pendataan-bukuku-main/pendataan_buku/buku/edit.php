
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_buku = (int) $_GET['id'];
$id_user = (int) $_SESSION['id_user'];

$query_buku = mysqli_query($conn, "
    SELECT * FROM buku
    WHERE id_buku = '$id_buku'
    AND id_user = '$id_user'
");

$buku = mysqli_fetch_assoc($query_buku);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

$error = "";

if (isset($_POST['simpan'])) {
    $id_kategori = (int) $_POST['id_kategori'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit_input = trim($_POST['penerbit']);
    $tahun_input = trim($_POST['tahun_terbit']);
    $isbn_input = trim($_POST['isbn']);
    $status = mysqli_real_escape_string($conn, $_POST['status_baca']);
    $catatan_input = trim($_POST['catatan']);

    $penerbit = ($penerbit_input == "")
        ? "NULL"
        : "'" . mysqli_real_escape_string($conn, $penerbit_input) . "'";

    $tahun = ($tahun_input == "")
        ? "NULL"
        : "'" . mysqli_real_escape_string($conn, $tahun_input) . "'";

    $isbn = ($isbn_input == "")
        ? "NULL"
        : "'" . mysqli_real_escape_string($conn, $isbn_input) . "'";

    $catatan = ($catatan_input == "")
        ? "NULL"
        : "'" . mysqli_real_escape_string($conn, $catatan_input) . "'";

    $update = mysqli_query($conn, "
        UPDATE buku SET
            id_kategori = '$id_kategori',
            judul_buku = '$judul',
            penulis = '$penulis',
            penerbit = $penerbit,
            tahun_terbit = $tahun,
            isbn = $isbn,
            status_baca = '$status',
            catatan = $catatan
        WHERE id_buku = '$id_buku'
        AND id_user = '$id_user'
    ");

    if ($update) {
        header("Location: index.php?status=berhasil_edit");
        exit;
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($conn);
    }
}

$kategori = mysqli_query($conn, "
    SELECT * FROM kategori
    ORDER BY nama_kategori ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Buku | BukuKu</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f3f6fb;
    color: #253858;
    min-height: 100vh;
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
    background: rgba(255,255,255,0.15);
    width: 42px;
    height: 42px;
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

.page {
    max-width: 850px;
    margin: 45px auto;
    padding: 0 20px;
}

.breadcrumb {
    color: #8290a3;
    font-size: 13px;
    margin-bottom: 20px;
}

.breadcrumb a {
    color: #3978c5;
    text-decoration: none;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    color: #142b4a;
    font-size: 27px;
    margin-bottom: 8px;
}

.page-heading p {
    color: #8290a3;
    font-size: 14px;
}

.form-card {
    background: white;
    padding: 35px;
    border-radius: 17px;
    box-shadow: 0 8px 30px rgba(20,43,74,0.06);
    border: 1px solid #edf1f7;
}

.form-title {
    padding-bottom: 20px;
    border-bottom: 1px solid #edf1f7;
    margin-bottom: 25px;
}

.form-title h3 {
    color: #17365f;
    font-size: 17px;
    margin-bottom: 5px;
}

.form-title p {
    color: #94a3b8;
    font-size: 12px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 5px;
}

.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    color: #344563;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

input, select, textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dce4ef;
    border-radius: 9px;
    background: #fbfcfe;
    color: #253858;
    font-size: 14px;
    outline: none;
    transition: 0.2s;
}

input:focus, select:focus, textarea:focus {
    border-color: #3978c5;
    background: white;
    box-shadow: 0 0 0 3px rgba(57,120,197,0.10);
}

textarea {
    resize: vertical;
    min-height: 100px;
}

.error {
    background: #fff1f0;
    color: #b42318;
    border: 1px solid #ffd5d2;
    padding: 13px;
    border-radius: 9px;
    font-size: 13px;
    margin-bottom: 20px;
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid #edf1f7;
}

.btn {
    padding: 12px 22px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: 0.2s;
}

.btn-primary {
    background: linear-gradient(100deg, #1d4e89, #3978c5);
    color: white;
    box-shadow: 0 5px 12px rgba(37,99,170,0.15);
}

.btn-primary:hover {
    background: #173e70;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #eef2f7;
    color: #52647d;
}

.btn-secondary:hover {
    background: #e1e8f1;
}

.footer {
    text-align: center;
    color: #a0acbb;
    font-size: 12px;
    padding: 20px;
}

@media(max-width: 600px) {
    .header {
        padding: 16px 20px;
    }

    .page {
        margin: 28px auto;
    }

    .form-card {
        padding: 22px 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn {
        text-align: center;
        width: 100%;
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

<main class="page">

    <div class="breadcrumb">
        <a href="../index.php">Dashboard</a> /
        <a href="index.php">Data Buku</a> /
        Edit Buku
    </div>

    <div class="page-heading">
        <h1>Edit Data Buku</h1>
        <p>Perbarui informasi koleksi buku pribadi Anda.</p>
    </div>

    <div class="form-card">

        <div class="form-title">
            <h3>Informasi Buku</h3>
            <p>Silakan periksa dan ubah informasi buku di bawah ini.</p>
        </div>

        <?php if ($error != ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group full">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku"
                        value="<?php echo htmlspecialchars($buku['judul_buku'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Masukkan judul buku" required>
                </div>

                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis"
                        value="<?php echo htmlspecialchars($buku['penulis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Nama penulis" required>
                </div>

                <div class="form-group">
                    <label>Kategori Buku</label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?php echo $k['id_kategori']; ?>"
                                <?php echo ($k['id_kategori'] == $buku['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($k['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit"
                        value="<?php echo htmlspecialchars($buku['penerbit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Nama penerbit">
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                        min="1000" max="9999"
                        value="<?php echo htmlspecialchars($buku['tahun_terbit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Contoh: 2020">
                </div>

                <div class="form-group full">
                    <label>ISBN</label>
                    <input type="text" name="isbn"
                        value="<?php echo htmlspecialchars($buku['isbn'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Masukkan nomor ISBN">
                </div>

                <div class="form-group full">
                    <label>Status Baca</label>
                    <select name="status_baca" required>
                        <option value="Belum Dibaca"
                            <?php echo ($buku['status_baca'] == 'Belum Dibaca') ? 'selected' : ''; ?>>
                            Belum Dibaca
                        </option>
                        <option value="Sedang Dibaca"
                            <?php echo ($buku['status_baca'] == 'Sedang Dibaca') ? 'selected' : ''; ?>>
                            Sedang Dibaca
                        </option>
                        <option value="Selesai Dibaca"
                            <?php echo ($buku['status_baca'] == 'Selesai Dibaca') ? 'selected' : ''; ?>>
                            Selesai Dibaca
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Catatan</label>
                    <textarea name="catatan"
                        placeholder="Tambahkan catatan tentang buku ini..."><?php echo htmlspecialchars($buku['catatan'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<footer class="footer">
    © 2026 BukuKu. Sistem Pendataan Buku Pribadi.
</footer>

</body>
</html>
