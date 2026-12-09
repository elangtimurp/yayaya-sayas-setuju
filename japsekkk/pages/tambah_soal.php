<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori = $_POST['kategori'];
    $materi = trim($_POST['materi']);
    $pertanyaan = trim($_POST['pertanyaan']);
    $opsi_a = trim($_POST['opsi_a']);
    $opsi_b = trim($_POST['opsi_b']);
    $opsi_c = trim($_POST['opsi_c']);
    $opsi_d = trim($_POST['opsi_d']);
    $jawaban_benar = isset($_POST['jawaban_benar']) ? $_POST['jawaban_benar'] : '';

    if (!in_array($kategori, ['Bunpou', 'Kotoba'], true) || $materi === '' || $pertanyaan === '' || $opsi_a === '' || $opsi_b === '' || $opsi_c === '' || $opsi_d === '' || !in_array($jawaban_benar, ['A', 'B', 'C', 'D'], true)) {
        $error = "Semua kolom dan kunci jawaban wajib diisi.";
    } else {
        $pertanyaan_html = str_replace(["\r\n", "\r", "\n"], '<br>', htmlspecialchars($pertanyaan, ENT_QUOTES, 'UTF-8'));

        $kategori_safe = mysqli_real_escape_string($conn, $kategori);
        $materi_safe = mysqli_real_escape_string($conn, $materi);
        $pertanyaan_safe = mysqli_real_escape_string($conn, $pertanyaan_html);
        $opsi_a_safe = mysqli_real_escape_string($conn, $opsi_a);
        $opsi_b_safe = mysqli_real_escape_string($conn, $opsi_b);
        $opsi_c_safe = mysqli_real_escape_string($conn, $opsi_c);
        $opsi_d_safe = mysqli_real_escape_string($conn, $opsi_d);
        $jawaban_safe = mysqli_real_escape_string($conn, $jawaban_benar);

        $query = "INSERT INTO soal_kuis (user_id, kategori, materi, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) 
                  VALUES ($user_id, '$kategori_safe', '$materi_safe', '$pertanyaan_safe', '$opsi_a_safe', '$opsi_b_safe', '$opsi_c_safe', '$opsi_d_safe', '$jawaban_safe')";

        if (mysqli_query($conn, $query)) {
            header("Location: bank_soal.php");
            exit;
        } else {
            $error = "Gagal menyimpan soal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumbang Soal - Japan Sekai</title>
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
            <li><a href="bunpou.php">Bunpou</a></li>
            <li><a href="bank_soal.php" class="active">Bank Soal</a></li>
            <li><a href="kuis.php">Arena Kuis</a></li>
            <li class="nav-user"><a href="profil.php" style="color: inherit; padding: 0;"><?php echo htmlspecialchars($_SESSION['nama']); ?></a></li>
            <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Sumbang Soal Latihan</h1>
        <a href="bank_soal.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah_soal.php">
            <div class="form-group">
                <label>Kategori Kuis</label>
                <select name="kategori" required>
                    <option value="Bunpou">Bunpou (Tata Bahasa)</option>
                    <option value="Kotoba">Kotoba (Kosakata / Kanji)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Topik Materi</label>
                <input type="text" name="materi" placeholder="Contoh: Partikel, Bentuk Te, Arti Kanji" required>
            </div>
            <div class="form-group">
                <label>Pertanyaan</label>
                <textarea name="pertanyaan" rows="3" placeholder="Tulis kalimat soal di sini..." required></textarea>
            </div>
            <div class="form-group">
                <label>Opsi A</label>
                <input type="text" name="opsi_a" required>
            </div>
            <div class="form-group">
                <label>Opsi B</label>
                <input type="text" name="opsi_b" required>
            </div>
            <div class="form-group">
                <label>Opsi C</label>
                <input type="text" name="opsi_c" required>
            </div>
            <div class="form-group">
                <label>Opsi D</label>
                <input type="text" name="opsi_d" required>
            </div>
            <div class="form-group">
                <label>Kunci Jawaban</label>
                <div class="radio-inline">
                    <label><input type="radio" name="jawaban_benar" value="A" required> A</label>
                    <label><input type="radio" name="jawaban_benar" value="B"> B</label>
                    <label><input type="radio" name="jawaban_benar" value="C"> C</label>
                    <label><input type="radio" name="jawaban_benar" value="D"> D</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Soal</button>
        </form>
    </div>
</main>

</body>
</html>