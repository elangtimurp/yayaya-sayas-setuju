<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $level = in_array($_POST['level'], ['N5', 'N4'], true) ? $_POST['level'] : 'N5';
    $judul_pola = trim($_POST['judul_pola']);
    $rumus = trim($_POST['rumus']);
    $penjelasan = trim($_POST['penjelasan']);
    $contoh_jp = trim($_POST['contoh_jp']);
    $contoh_id = trim($_POST['contoh_id']);

    if ($judul_pola === '' || $rumus === '' || $penjelasan === '' || $contoh_jp === '' || $contoh_id === '') {
        $error = "Semua kolom wajib diisi.";
    } else {
        $level_safe = mysqli_real_escape_string($conn, $level);
        $judul_safe = mysqli_real_escape_string($conn, $judul_pola);
        $rumus_safe = mysqli_real_escape_string($conn, $rumus);
        $penjelasan_safe = mysqli_real_escape_string($conn, $penjelasan);
        $contoh_jp_safe = mysqli_real_escape_string($conn, $contoh_jp);
        $contoh_id_safe = mysqli_real_escape_string($conn, $contoh_id);

        $query = "INSERT INTO materi_bunpou (user_id, level, judul_pola, rumus, penjelasan, contoh_jp, contoh_id) 
                  VALUES ($user_id, '$level_safe', '$judul_safe', '$rumus_safe', '$penjelasan_safe', '$contoh_jp_safe', '$contoh_id_safe')";

        if (mysqli_query($conn, $query)) {
            header("Location: bunpou.php");
            exit;
        } else {
            $error = "Gagal menyimpan materi: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Materi Bunpou - Japan Sekai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="kana.php">Kana</a></li>
            <li><a href="kotoba.php">Kotoba</a></li>
            <li><a href="bunpou.php" class="active">Bunpou</a></li>
            <li><a href="bank_soal.php">Bank Soal</a></li>
            <li><a href="kuis.php">Arena Kuis</a></li>
            <li class="nav-user"><a href="profil.php" style="color: inherit; padding: 0;"><?php echo htmlspecialchars($_SESSION['nama']); ?></a></li>
            <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Tambah Catatan Pola Kalimat</h1>
        <a href="bunpou.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah_bunpou.php">
            <div class="form-group">
                <label>Level JLPT</label>
                <select name="level">
                    <option value="N5">JLPT N5</option>
                    <option value="N4">JLPT N4</option>
                </select>
            </div>
            <div class="form-group">
                <label>Judul Pola Kalimat</label>
                <input type="text" name="judul_pola" placeholder="Contoh: ～たいです (Ingin melakukan...)" required>
            </div>
            <div class="form-group">
                <label>Rumus Sambungan</label>
                <input type="text" name="rumus" placeholder="Contoh: Kata Kerja (Bentuk Masu dicoret) + たいです" required>
            </div>
            <div class="form-group">
                <label>Penjelasan Penggunaan</label>
                <textarea name="penjelasan" rows="3" placeholder="Jelaskan fungsi dan situasi pemakaian pola kalimat ini..." required></textarea>
            </div>
            <div class="form-group">
                <label>Contoh Kalimat (Bahasa Jepang)</label>
                <input type="text" name="contoh_jp" placeholder="Contoh: にほんへ いきたいです。" required>
            </div>
            <div class="form-group">
                <label>Arti Contoh Kalimat (Bahasa Indonesia)</label>
                <input type="text" name="contoh_id" placeholder="Contoh: Saya ingin pergi ke Jepang." required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pola Kalimat</button>
        </form>
    </div>
</main>

</body>
</html>