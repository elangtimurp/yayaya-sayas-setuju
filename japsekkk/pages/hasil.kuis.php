<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['soal_id']) || !is_array($_POST['soal_id'])) {
    header("Location: kuis.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$kategori = (isset($_POST['kategori']) && $_POST['kategori'] === 'Kotoba') ? 'Kotoba' : 'Bunpou';
$soal_ids = $_POST['soal_id'];
$jawaban_user = (isset($_POST['jawaban']) && is_array($_POST['jawaban'])) ? $_POST['jawaban'] : [];
$jumlah_benar = 0;
$pembahasan = [];

foreach ($soal_ids as $sid) {
    $sid = (int)$sid;
    $query = mysqli_query($conn, "SELECT * FROM soal_kuis WHERE id = $sid");
    if ($query && $soal = mysqli_fetch_assoc($query)) {
        $pilih_raw = isset($jawaban_user[$sid]) ? $jawaban_user[$sid] : '-';
        $pilih = in_array($pilih_raw, ['A', 'B', 'C', 'D'], true) ? $pilih_raw : '-';
        $is_benar = ($pilih === $soal['jawaban_benar']);
        if ($is_benar) {
            $jumlah_benar++;
        }
        $pembahasan[] = [
            'pertanyaan' => $soal['pertanyaan'],
            'materi' => $soal['materi'],
            'opsi' => [
                'A' => $soal['opsi_a'],
                'B' => $soal['opsi_b'],
                'C' => $soal['opsi_c'],
                'D' => $soal['opsi_d']
            ],
            'pilih' => $pilih,
            'kunci' => $soal['jawaban_benar'],
            'is_benar' => $is_benar
        ];
    }
}

$total_soal = count($pembahasan);
$skor = $total_soal > 0 ? round(($jumlah_benar / $total_soal) * 100) : 0;
$kategori_safe = mysqli_real_escape_string($conn, $kategori);
mysqli_query($conn, "INSERT INTO riwayat_kuis (user_id, kategori, skor, benar, total_soal, tanggal) 
                     VALUES ($user_id, '$kategori_safe', $skor, $jumlah_benar, $total_soal, NOW())");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis - Japan Sekai</title>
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
        <h1>Hasil Kuis <?php echo $kategori; ?></h1>
        <div>
            <a href="kuis.php?kategori=<?php echo $kategori; ?>" class="btn btn-primary">Main Lagi</a>
            <a href="../index.php" class="btn btn-secondary">Lihat Leaderboard</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card stat-card">
            <h3>Skor Diperoleh</h3>
            <div class="number"><?php echo $skor; ?> pts</div>
        </div>
        <div class="card stat-card">
            <h3>Jawaban Benar</h3>
            <div class="number"><?php echo $jumlah_benar; ?> / <?php echo $total_soal; ?></div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 17px; margin-bottom: 14px; color: #1b365d;">Evaluasi & Kunci Jawaban</h2>
        <?php foreach ($pembahasan as $index => $item): ?>
            <div class="review-box <?php echo $item['is_benar'] ? 'review-benar' : 'review-salah'; ?>">
                <div class="soal-materi">Soal <?php echo $index + 1; ?> &bull; <?php echo htmlspecialchars($item['materi']); ?></div>
                <p class="jp-text" style="margin-bottom: 6px;"><?php echo $item['pertanyaan']; ?></p>
                <p style="font-size: 13px;">
                    Jawaban Kamu: <strong><?php echo $item['pilih']; ?><?php echo isset($item['opsi'][$item['pilih']]) ? '. ' . htmlspecialchars($item['opsi'][$item['pilih']]) : ''; ?></strong>
                    <?php if (!$item['is_benar']): ?>
                        &nbsp;|&nbsp; Kunci: <strong><?php echo $item['kunci'] . '. ' . htmlspecialchars($item['opsi'][$item['kunci']]); ?></strong>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</main>

</body>
</html>