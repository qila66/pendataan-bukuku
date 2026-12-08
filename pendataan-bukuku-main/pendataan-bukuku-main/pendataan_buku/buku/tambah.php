
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$error = "";

if (isset($_POST['simpan'])) {
    $id_user = (int) $_SESSION['id_user'];
    $id_kategori = (int) ($_POST['id_kategori'] ?? 0);

    $judul = mysqli_real_escape_string($conn, trim($_POST['judul_buku'] ?? ''));
    $penulis = mysqli_real_escape_string($conn, trim($_POST['penulis'] ?? ''));

    $penerbit_input = trim($_POST['penerbit'] ?? '');
    $penerbit = mysqli_real_escape_string($conn, $penerbit_input);

    $tahun_input = trim($_POST['tahun_terbit'] ?? '');
    $tahun = mysqli_real_escape_string($conn, $tahun_input);

    // ISBN boleh kosong atau diisi
    $isbn_input = trim($_POST['isbn'] ?? '');
    $isbn = mysqli_real_escape_string($conn, $isbn_input);

    $status = mysqli_real_escape_string($conn, $_POST['status_baca'] ?? 'Belum Dibaca');

    $catatan_input = trim($_POST['catatan'] ?? '');
    $catatan = mysqli_real_escape_string($conn, $catatan_input);

    $tahun = ($tahun == "") ? "NULL" : "'$tahun'";
    $penerbit = ($penerbit == "") ? "NULL" : "'$penerbit'";

    // ISBN kosong disimpan sebagai string kosong, bukan NULL
    $isbn = "'$isbn'";

    $catatan = ($catatan == "") ? "NULL" : "'$catatan'";

    $query = mysqli_query($conn, "
        INSERT INTO buku
        (id_user, id_kategori, judul_buku, penulis, penerbit, tahun_terbit, isbn, status_baca, catatan)
        VALUES
        ('$id_user', '$id_kategori', '$judul', '$penulis', $penerbit, $tahun, $isbn, '$status', $catatan)
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan buku: " . mysqli_error($conn);
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | BukuKu</title>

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
            max-width: 850px;
            margin: auto;
        }

        .header {
            background: linear-gradient(120deg, #102440, #1D4E89);
            color: white;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(16, 36, 64, 0.12);
        }

        .brand {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #B9D4F5;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 26px;
            margin: 0 0 8px;
        }

        .header p {
            color: #D8E6F7;
            font-size: 14px;
            margin: 0;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #E8EDF5;
            box-shadow: 0 5px 22px rgba(31, 54, 82, 0.06);
        }

        .content h2 {
            color: #142B4A;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .description {
            color: #8290A3;
            font-size: 13px;
            margin: 0 0 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            color: #344861;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .required {
            color: #D14B55;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #DCE4EE;
            border-radius: 8px;
            background: #FFFFFF;
            color: #344861;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3978C5;
            box-shadow: 0 0 0 3px rgba(57, 120, 197, 0.10);
        }

        input::placeholder, textarea::placeholder {
            color: #A7B1BE;
        }

        textarea {
            resize: vertical;
            min-height: 105px;
        }

        .hint {
            display: block;
            color: #98A4B3;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert {
            background: #FCEBEC;
            border: 1px solid #F4C9CC;
            color: #B52F3A;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
            padding-top: 22px;
            border-top: 1px solid #EDF1F6;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-simpan {
            background: #1D4E89;
            color: white;
        }

        .btn-simpan:hover {
            background: #143B6B;
            transform: translateY(-1px);
        }

        .btn-kembali {
            background: #EAF0F8;
            color: #24466F;
        }

        .btn-kembali:hover {
            background: #DCE7F4;
        }

        .footer {
            text-align: center;
            color: #9AA6B5;
            font-size: 12px;
            margin-top: 24px;
        }

        @media (max-width: 650px) {
            body {
                padding: 16px;
            }

            .header {
                padding: 23px 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .content {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="brand">BUKUKU · PERSONAL LIBRARY</div>
        <h1>Tambah Data Buku</h1>
        <p>Lengkapi informasi buku untuk menambah koleksi bacaan pribadi Anda.</p>
    </div>

    <div class="content">

        <h2>Informasi Buku</h2>
        <p class="description">
            Isi data buku pada kolom yang tersedia.
            Kolom bertanda <span class="required">*</span> wajib diisi.
        </p>

        <?php if ($error != ""): ?>
            <div class="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group full">
                    <label>Judul Buku <span class="required">*</span></label>
                    <input type="text"
                           name="judul_buku"
                           placeholder="Masukkan judul buku"
                           value="<?php echo htmlspecialchars($_POST['judul_buku'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Penulis <span class="required">*</span></label>
                    <input type="text"
                           name="penulis"
                           placeholder="Masukkan nama penulis"
                           value="<?php echo htmlspecialchars($_POST['penulis'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori Buku <span class="required">*</span></label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?php echo $k['id_kategori']; ?>"
                                <?php echo (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($k['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text"
                           name="penerbit"
                           placeholder="Masukkan nama penerbit"
                           value="<?php echo htmlspecialchars($_POST['penerbit'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number"
                           name="tahun_terbit"
                           min="1000"
                           max="9999"
                           placeholder="Contoh: 2024"
                           value="<?php echo htmlspecialchars($_POST['tahun_terbit'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>ISBN (Opsional)</label>
                    <input type="text"
                           name="isbn"
                           placeholder="Masukkan nomor ISBN jika tersedia"
                           value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>">
                    <span class="hint">Boleh dikosongkan jika buku tidak memiliki ISBN.</span>
                </div>

                <div class="form-group">
                    <label>Status Baca <span class="required">*</span></label>
                    <select name="status_baca" required>
                        <option value="Belum Dibaca"
                            <?php echo (!isset($_POST['status_baca']) || $_POST['status_baca'] == 'Belum Dibaca') ? 'selected' : ''; ?>>
                            Belum Dibaca
                        </option>
                        <option value="Sedang Dibaca"
                            <?php echo (isset($_POST['status_baca']) && $_POST['status_baca'] == 'Sedang Dibaca') ? 'selected' : ''; ?>>
                            Sedang Dibaca
                        </option>
                        <option value="Selesai Dibaca"
                            <?php echo (isset($_POST['status_baca']) && $_POST['status_baca'] == 'Selesai Dibaca') ? 'selected' : ''; ?>>
                            Selesai Dibaca
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Catatan</label>
                    <textarea name="catatan"
                              placeholder="Tambahkan catatan tentang buku (opsional)"><?php echo htmlspecialchars($_POST['catatan'] ?? ''); ?></textarea>
                    <span class="hint">Kolom ini boleh dikosongkan jika tidak ada catatan.</span>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" name="simpan" class="btn btn-simpan">
                    Simpan Buku
                </button>

                <a href="index.php" class="btn btn-kembali">
                    ← Kembali
                </a>
            </div>

        </form>

    </div>

    <div class="footer">
        © 2026 BukuKu · Sistem Informasi Pendataan Buku Bacaan Pribadi
    </div>

</div>

</body>
</html>
