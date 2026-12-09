<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$kategori = (isset($_GET['kategori']) && $_GET['kategori'] === 'Kotoba') ? 'Kotoba' : 'Bunpou';
$limit = isset($_GET['jumlah']) ? (int)$_GET['jumlah'] : 5;
if (!in_array($limit, [5, 10, 15])) {
    $limit = 5;
}

$kategori_safe = mysqli_real_escape_string($conn, $kategori);
$result = mysqli_query($conn, "SELECT * FROM soal_kuis WHERE kategori = '$kategori_safe' ORDER BY RAND() LIMIT $limit");
$total_soal = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arena Kuis - Japan Sekai</title>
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
            <li><a href="bank_soal.php">Bank Soal</a></li>
            <li><a href="kuis.php" class="active">Arena Kuis</a></li>
            <li class="nav-user"><?php echo htmlspecialchars($_SESSION['nama']); ?></li>
            <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Arena Kuis: <?php echo $kategori; ?></h1>
        <span><?php echo $total_soal; ?> Soal</span>
    </div>

    <div class="card">
        <form method="GET" action="kuis.php" class="filter-bar" style="margin-bottom: 0;">
            <select name="kategori">
                <option value="Bunpou" <?php if ($kategori === 'Bunpou') echo 'selected'; ?>>Mode: Bunpou (Tata Bahasa)</option>
                <option value="Kotoba" <?php if ($kategori === 'Kotoba') echo 'selected'; ?>>Mode: Kotoba (Kosakata)</option>
            </select>
            <select name="jumlah">
                <option value="5" <?php if ($limit === 5) echo 'selected'; ?>>5 Soal</option>
                <option value="10" <?php if ($limit === 10) echo 'selected'; ?>>10 Soal</option>
                <option value="15" <?php if ($limit === 15) echo 'selected'; ?>>15 Soal</option>
            </select>
            <button type="submit" class="btn btn-secondary">Muat Soal Baru</button>
        </form>
    </div>

    <div class="card">
        <?php if ($total_soal > 0): ?>
            <form method="POST" action="hasil_kuis.php">
                <input type="hidden" name="kategori" value="<?php echo $kategori; ?>">
                <?php $no = 1; while ($soal = mysqli_fetch_assoc($result)): ?>
                    <div class="soal-item">
                        <input type="hidden" name="soal_id[]" value="<?php echo $soal['id']; ?>">
                        <div class="soal-materi">Soal <?php echo $no++; ?> &bull; <?php echo htmlspecialchars($soal['materi']); ?></div>
                        <div class="soal-tanya jp-text"><?php echo $soal['pertanyaan']; ?></div>
                        <div class="opsi-list">
                            <label class="opsi-label jp-text">
                                <input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="A" required>
                                A. <?php echo htmlspecialchars($soal['opsi_a']); ?>
                            </label>
                            <label class="opsi-label jp-text">
                                <input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="B">
                                B. <?php echo htmlspecialchars($soal['opsi_b']); ?>
                            </label>
                            <label class="opsi-label jp-text">
                                <input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="C">
                                C. <?php echo htmlspecialchars($soal['opsi_c']); ?>
                            </label>
                            <label class="opsi-label jp-text">
                                <input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="D">
                                D. <?php echo htmlspecialchars($soal['opsi_d']); ?>
                            </label>
                        </div>
                    </div>
                <?php endwhile; ?>

                <button type="submit" class="btn btn-primary">Selesai & Hitung Skor</button>
            </form>
        <?php else: ?>
            <p>Belum ada soal untuk kategori ini. <a href="tambah_soal.php">Tambahkan soal baru</a> terlebih dahulu.</p>
        <?php endif; ?>
    </div>
</main>

</body>
</html>