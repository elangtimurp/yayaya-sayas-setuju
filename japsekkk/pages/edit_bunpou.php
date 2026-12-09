<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

$res = mysqli_query($conn, "SELECT * FROM materi_bunpou WHERE id = $id");
$data = $res ? mysqli_fetch_assoc($res) : null;

if (!$data || ((int)$data['user_id'] !== $user_id)) {
    header("Location: bunpou.php");
    exit;
}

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

        $query = "UPDATE materi_bunpou SET level = '$level_safe', judul_pola = '$judul_safe', rumus = '$rumus_safe', penjelasan = '$penjelasan_safe', contoh_jp = '$contoh_jp_safe', contoh_id = '$contoh_id_safe' WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header("Location: bunpou.php");
            exit;
        } else {
            $error = "Gagal memperbarui materi: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Materi Bunpou - Japan Sekai</title>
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
        <h1>Edit Catatan Pola Kalimat</h1>
        <a href="bunpou.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_bunpou.php">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-group">
                <label>Level JLPT</label>
                <select name="level">
                    <option value="N5" <?php if ($data['level'] === 'N5') echo 'selected'; ?>>JLPT N5</option>
                    <option value="N4" <?php if ($data['level'] === 'N4') echo 'selected'; ?>>JLPT N4</option>
                </select>
            </div>
            <div class="form-group">
                <label>Judul Pola Kalimat</label>
                <input type="text" name="judul_pola" value="<?php echo htmlspecialchars($data['judul_pola']); ?>" required>
            </div>
            <div class="form-group">
                <label>Rumus Sambungan</label>
                <input type="text" name="rumus" value="<?php echo htmlspecialchars($data['rumus']); ?>" required>
            </div>
            <div class="form-group">
                <label>Penjelasan Penggunaan</label>
                <textarea name="penjelasan" rows="3" required><?php echo htmlspecialchars($data['penjelasan']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Contoh Kalimat (Bahasa Jepang)</label>
                <input type="text" name="contoh_jp" value="<?php echo htmlspecialchars($data['contoh_jp']); ?>" required>
            </div>
            <div class="form-group">
                <label>Arti Contoh Kalimat (Bahasa Indonesia)</label>
                <input type="text" name="contoh_id" value="<?php echo htmlspecialchars($data['contoh_id']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>