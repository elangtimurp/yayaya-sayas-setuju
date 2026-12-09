<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

$res = mysqli_query($conn, "SELECT * FROM soal_kuis WHERE id = $id");
$data = $res ? mysqli_fetch_assoc($res) : null;

if (!$data || ((int)$data['user_id'] !== $user_id)) {
    header("Location: bank_soal.php");
    exit;
}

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

        $query = "UPDATE soal_kuis SET kategori = '$kategori_safe', materi = '$materi_safe', pertanyaan = '$pertanyaan_safe', opsi_a = '$opsi_a_safe', opsi_b = '$opsi_b_safe', opsi_c = '$opsi_c_safe', opsi_d = '$opsi_d_safe', jawaban_benar = '$jawaban_safe' WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: bank_soal.php");
            exit;
        } else {
            $error = "Gagal memperbarui soal: " . mysqli_error($conn);
        }
    }
}

$pertanyaan_teks = htmlspecialchars_decode(str_replace(['<br>', '<br/>', '<br />'], "\n", $data['pertanyaan']), ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Soal - Japan Sekai</title>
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
        <h1>Edit Soal Latihan</h1>
        <a href="bank_soal.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_soal.php">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-group">
                <label>Kategori Kuis</label>
                <select name="kategori" required>
                    <option value="Bunpou" <?php if ($data['kategori'] === 'Bunpou') echo 'selected'; ?>>Bunpou (Tata Bahasa)</option>
                    <option value="Kotoba" <?php if ($data['kategori'] === 'Kotoba') echo 'selected'; ?>>Kotoba (Kosakata / Kanji)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Topik Materi</label>
                <input type="text" name="materi" value="<?php echo htmlspecialchars($data['materi']); ?>" required>
            </div>
            <div class="form-group">
                <label>Pertanyaan</label>
                <textarea name="pertanyaan" rows="3" required><?php echo htmlspecialchars($pertanyaan_teks); ?></textarea>
            </div>
            <div class="form-group">
                <label>Opsi A</label>
                <input type="text" name="opsi_a" value="<?php echo htmlspecialchars($data['opsi_a']); ?>" required>
            </div>
            <div class="form-group">
                <label>Opsi B</label>
                <input type="text" name="opsi_b" value="<?php echo htmlspecialchars($data['opsi_b']); ?>" required>
            </div>
            <div class="form-group">
                <label>Opsi C</label>
                <input type="text" name="opsi_c" value="<?php echo htmlspecialchars($data['opsi_c']); ?>" required>
            </div>
            <div class="form-group">
                <label>Opsi D</label>
                <input type="text" name="opsi_d" value="<?php echo htmlspecialchars($data['opsi_d']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kunci Jawaban</label>
                <div class="radio-inline">
                    <label><input type="radio" name="jawaban_benar" value="A" <?php if ($data['jawaban_benar'] === 'A') echo 'checked'; ?> required> A</label>
                    <label><input type="radio" name="jawaban_benar" value="B" <?php if ($data['jawaban_benar'] === 'B') echo 'checked'; ?>> B</label>
                    <label><input type="radio" name="jawaban_benar" value="C" <?php if ($data['jawaban_benar'] === 'C') echo 'checked'; ?>> C</label>
                    <label><input type="radio" name="jawaban_benar" value="D" <?php if ($data['jawaban_benar'] === 'D') echo 'checked'; ?>> D</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>