<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'semua';
$index = isset($_GET['i']) ? max(0, (int)$_GET['i']) : 0;

if ($is_logged_in && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kotoba_id'], $_POST['set_status'])) {
    $kid = (int)$_POST['kotoba_id'];
    $st = ((int)$_POST['set_status'] === 1) ? 1 : 0;
    if ($kid > 0) {
        $cek = mysqli_query($conn, "SELECT id FROM user_kotoba WHERE user_id = $user_id AND kotoba_id = $kid");
        if ($cek && $r = mysqli_fetch_assoc($cek)) {
            mysqli_query($conn, "UPDATE user_kotoba SET status_hafal = $st WHERE id = " . (int)$r['id']);
        } else {
            mysqli_query($conn, "INSERT INTO user_kotoba (user_id, kotoba_id, status_hafal) VALUES ($user_id, $kid, $st)");
        }
    }
    $next_i = ($mode === 'belum' && $st === 1) ? $index : ($index + 1);
    header("Location: flashcard.php?kategori=" . urlencode($kategori) . "&mode=" . urlencode($mode) . "&i=" . $next_i);
    exit;
}

$where = [];
if ($kategori !== '') {
    $kategori_safe = mysqli_real_escape_string($conn, $kategori);
    $where[] = "k.kategori = '$kategori_safe'";
}
if ($is_logged_in && $mode === 'belum') {
    $where[] = "(uk.status_hafal IS NULL OR uk.status_hafal = 0)";
}

$sql = "SELECT k.*, COALESCE(uk.status_hafal, 0) AS sudah_hafal
        FROM kotoba k
        LEFT JOIN user_kotoba uk ON k.id = uk.kotoba_id AND uk.user_id = $user_id";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY k.id ASC";

$res = mysqli_query($conn, $sql);
$cards = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $cards[] = $row;
    }
}

$total = count($cards);
if ($total > 0 && $index >= $total) {
    $index = 0;
}
$current = $total > 0 ? $cards[$index] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flashcard Kotoba - Japan Sekai</title>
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
            <?php if ($is_logged_in): ?>
                <li class="nav-user"><a href="profil.php" style="color: inherit; padding: 0;"><?php echo htmlspecialchars($_SESSION['nama']); ?></a></li>
                <li><a href="../auth/logout.php">Keluar</a></li>
            <?php else: ?>
                <li><a href="../auth/login.php">Masuk</a></li>
                <li><a href="../auth/register.php">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Mode Flashcard Hafalan</h1>
        <a href="kotoba.php" class="btn btn-secondary">Kembali ke Tabel Kotoba</a>
    </div>

    <div class="card">
        <form method="GET" action="flashcard.php" class="filter-bar" style="margin-bottom: 0;">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Kata Benda" <?php if ($kategori == 'Kata Benda') echo 'selected'; ?>>Kata Benda</option>
                <option value="Kata Kerja" <?php if ($kategori == 'Kata Kerja') echo 'selected'; ?>>Kata Kerja</option>
                <option value="Kata Sifat" <?php if ($kategori == 'Kata Sifat') echo 'selected'; ?>>Kata Sifat</option>
                <option value="Lainnya" <?php if ($kategori == 'Lainnya') echo 'selected'; ?>>Lainnya</option>
            </select>
            <?php if ($is_logged_in): ?>
                <select name="mode">
                    <option value="semua" <?php if ($mode == 'semua') echo 'selected'; ?>>Semua Kosakata</option>
                    <option value="belum" <?php if ($mode == 'belum') echo 'selected'; ?>>Khusus Belum Hafal</option>
                </select>
            <?php endif; ?>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>
    </div>

    <?php if ($current): ?>
        <div class="card" style="text-align: center; padding: 36px 24px;">
            <div style="margin-bottom: 14px; display: flex; justify-content: center; gap: 8px; align-items: center;">
                <span class="badge badge-info">Kartu <?php echo ($index + 1); ?> dari <?php echo $total; ?></span>
                <span class="badge badge-info"><?php echo htmlspecialchars($current['kategori']); ?></span>
                <?php if ($is_logged_in): ?>
                    <span class="badge <?php echo $current['sudah_hafal'] ? 'badge-success' : 'badge-warning'; ?>">
                        <?php echo $current['sudah_hafal'] ? 'Sudah Hafal' : 'Belum Hafal'; ?>
                    </span>
                <?php endif; ?>
            </div>

            <div id="flashcard-box" onclick="balikKartu()" style="cursor: pointer; border: 2px dashed #cbd3e0; border-radius: 10px; padding: 38px 20px; margin: 16px auto; max-width: 520px; background-color: #fafbfd;">
                <div id="sisi-depan">
                    <div class="jp-text" style="font-size: 38px; font-weight: bold; color: #162b49;">
                        <?php echo $current['kanji'] !== '-' ? htmlspecialchars($current['kanji']) : htmlspecialchars($current['hiragana']); ?>
                    </div>
                    <?php if ($current['kanji'] !== '-'): ?>
                        <div class="jp-text" style="font-size: 20px; color: #5c667a; margin-top: 8px;">
                            <?php echo htmlspecialchars($current['hiragana']); ?>
                        </div>
                    <?php endif; ?>
                    <p style="font-size: 12px; color: #8c96a6; margin-top: 18px;">Klik kartu untuk melihat arti</p>
                </div>

                <div id="sisi-belakang" style="display: none;">
                    <div style="font-size: 26px; font-weight: bold; color: #c93b3b;">
                        <?php echo htmlspecialchars($current['arti']); ?>
                    </div>
                    <div class="jp-text" style="font-size: 16px; color: #5c667a; margin-top: 8px;">
                        <?php echo htmlspecialchars($current['kanji']); ?> &bull; <?php echo htmlspecialchars($current['hiragana']); ?>
                    </div>
                    <p style="font-size: 12px; color: #8c96a6; margin-top: 18px;">Klik kartu untuk kembali</p>
                </div>
            </div>

            <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-top: 18px;">
                <a href="flashcard.php?kategori=<?php echo urlencode($kategori); ?>&mode=<?php echo urlencode($mode); ?>&i=<?php echo ($index - 1 + $total) % $total; ?>" class="btn btn-secondary">&larr; Sebelumnya</a>
                <button type="button" onclick="balikKartu()" class="btn btn-primary">Balik Kartu</button>
                <a href="flashcard.php?kategori=<?php echo urlencode($kategori); ?>&mode=<?php echo urlencode($mode); ?>&i=<?php echo ($index + 1) % $total; ?>" class="btn btn-secondary">Berikutnya &rarr;</a>
            </div>

            <?php if ($is_logged_in): ?>
                <form method="POST" action="flashcard.php?kategori=<?php echo urlencode($kategori); ?>&mode=<?php echo urlencode($mode); ?>&i=<?php echo $index; ?>" style="margin-top: 16px;">
                    <input type="hidden" name="kotoba_id" value="<?php echo $current['id']; ?>">
                    <?php if ($current['sudah_hafal']): ?>
                        <button type="submit" name="set_status" value="0" class="btn btn-secondary btn-sm">Tandai Belum Hafal</button>
                    <?php else: ?>
                        <button type="submit" name="set_status" value="1" class="btn btn-primary btn-sm">Tandai Sudah Hafal & Lanjut</button>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="card">
            <p>Tidak ada kosakata untuk filter ini. Semua kosakata pada kategori ini sudah kamu hafal!</p>
        </div>
    <?php endif; ?>
</main>

<script>
function balikKartu() {
    var depan = document.getElementById('sisi-depan');
    var belakang = document.getElementById('sisi-belakang');
    if (depan.style.display === 'none') {
        depan.style.display = 'block';
        belakang.style.display = 'none';
    } else {
        depan.style.display = 'none';
        belakang.style.display = 'block';
    }
}
</script>

</body>
</html>