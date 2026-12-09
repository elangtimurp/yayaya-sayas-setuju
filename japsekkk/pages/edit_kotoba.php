<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

$res = mysqli_query($conn, "SELECT * FROM kotoba WHERE id = $id");
$data = $res ? mysqli_fetch_assoc($res) : null;

if (!$data || ((int)$data['user_id'] !== $user_id)) {
    header("Location: kotoba.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kanji = trim($_POST['kanji']);
    $hiragana = trim($_POST['hiragana']);
    $arti = trim($_POST['arti']);
    $kategori = $_POST['kategori'];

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

        $query = "UPDATE kotoba SET kanji = '$kanji_safe', hiragana = '$hiragana_safe', arti = '$arti_safe', kategori = '$kategori_safe' WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: kotoba.php");
            exit;
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kotoba - Japan Sekai</title>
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
        <h1>Edit Kotoba</h1>
        <a href="kotoba.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_kotoba.php">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-group">
                <label>Kanji</label>
                <input type="text" name="kanji" value="<?php echo htmlspecialchars($data['kanji']); ?>">
            </div>
            <div class="form-group">
                <label>Hiragana / Katakana</label>
                <input type="text" name="hiragana" value="<?php echo htmlspecialchars($data['hiragana']); ?>" required>
            </div>
            <div class="form-group">
                <label>Arti Bahasa Indonesia</label>
                <input type="text" name="arti" value="<?php echo htmlspecialchars($data['arti']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="Kata Benda" <?php if ($data['kategori'] === 'Kata Benda') echo 'selected'; ?>>Kata Benda</option>
                    <option value="Kata Kerja" <?php if ($data['kategori'] === 'Kata Kerja') echo 'selected'; ?>>Kata Kerja</option>
                    <option value="Kata Sifat" <?php if ($data['kategori'] === 'Kata Sifat') echo 'selected'; ?>>Kata Sifat</option>
                    <option value="Lainnya" <?php if ($data['kategori'] === 'Lainnya') echo 'selected'; ?>>Lainnya</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>