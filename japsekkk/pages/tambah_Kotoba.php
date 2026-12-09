<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kanji = trim($_POST['kanji']);
    $hiragana = trim($_POST['hiragana']);
    $arti = trim($_POST['arti']);
    $kategori = $_POST['kategori'];
    $status_hafal = isset($_POST['status_hafal']) ? (int)$_POST['status_hafal'] : 0;

    if ($kanji === '') {
        $kanji = '-';
    }

    if ($hiragana === '' || $arti === '' || !in_array($kategori, ['Kata Benda', 'Kata Kerja', 'Kata Sifat', 'Lainnya'], true)) {
        $error = "Hiragana, arti, dan kategori wajib diisi.";
    } else {
        $kanji_safe = mysqli_real_escape_string($conn, $kanji);
        $hiragana_safe = mysqli_real_escape_string($conn, $hiragana);
        $arti_safe = mysqli_real_escape_string($conn, $arti);
        $kategori_safe = mysqli_real_escape_string($conn, $kategori);

        $query = "INSERT INTO kotoba (user_id, kanji, hiragana, arti, kategori) 
                  VALUES ($user_id, '$kanji_safe', '$hiragana_safe', '$arti_safe', '$kategori_safe')";

        if (mysqli_query($conn, $query)) {
            $new_id = mysqli_insert_id($conn);
            if ($status_hafal === 1) {
                mysqli_query($conn, "INSERT INTO user_kotoba (user_id, kotoba_id, status_hafal) VALUES ($user_id, $new_id, 1)");
            }
            header("Location: kotoba.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kotoba - Japan Sekai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="kana.php">Kana</a></li>
            <li><a href="kotoba.php" class="active">Kotoba</a></li>
            <li><a href="bunpou.php">Bunpou</a></li>
            <li><a href="bank_soal.php">Bank Soal</a></li>
            <li><a href="kuis.php">Arena Kuis</a></li>
            <li class="nav-user"><a href="profil.php" style="color: inherit; padding: 0;"><?php echo htmlspecialchars($_SESSION['nama']); ?></a></li>
            <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Tambah Kotoba Baru</h1>
        <a href="kotoba.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah_kotoba.php">
            <div class="form-group">
                <label>Kanji (kosongkan jika tidak ada)</label>
                <input type="text" name="kanji" placeholder="Contoh: 勉強">
            </div>
            <div class="form-group">
                <label>Hiragana / Katakana</label>
                <input type="text" name="hiragana" placeholder="Contoh: べんきょう" required>
            </div>
            <div class="form-group">
                <label>Arti Bahasa Indonesia</label>
                <input type="text" name="arti" placeholder="Contoh: Belajar" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="Kata Benda">Kata Benda</option>
                    <option value="Kata Kerja">Kata Kerja</option>
                    <option value="Kata Sifat">Kata Sifat</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Hafalan Pribadi</label>
                <div class="radio-inline">
                    <label><input type="radio" name="status_hafal" value="0" checked> Belum Hafal</label>
                    <label><input type="radio" name="status_hafal" value="1"> Sudah Hafal</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Kotoba</button>
        </form>
    </div>
</main>

</body>
</html>