<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;

if ($is_logged_in && isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];
    if ($hapus_id > 0) {
        mysqli_query($conn, "DELETE FROM materi_bunpou WHERE id = $hapus_id AND user_id = $user_id");
    }
    header("Location: bunpou.php");
    exit;
}

$level = isset($_GET['level']) ? $_GET['level'] : '';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$where = [];
if ($level !== '') {
    $level_safe = mysqli_real_escape_string($conn, $level);
    $where[] = "b.level = '$level_safe'";
}
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($conn, $cari);
    $where[] = "(b.judul_pola LIKE '%$cari_safe%' OR b.rumus LIKE '%$cari_safe%' OR b.penjelasan LIKE '%$cari_safe%' OR b.contoh_jp LIKE '%$cari_safe%')";
}

$sql = "SELECT b.*, u.nama AS penulis, u.role AS role_penulis FROM materi_bunpou b LEFT JOIN users u ON b.user_id = u.id";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY b.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bunpou - Japan Sekai</title>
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
        <h1>Catatan Pola Kalimat (Bunpou)</h1>
        <?php if ($is_logged_in): ?>
            <a href="tambah_bunpou.php" class="btn btn-primary">+ Tambah Pola Kalimat</a>
        <?php endif; ?>
    </div>

    <div class="card">
        <form method="GET" action="bunpou.php" class="filter-bar" style="margin-bottom: 0;">
            <input type="text" name="cari" placeholder="Cari pola kalimat atau contoh..." value="<?php echo htmlspecialchars($cari); ?>">
            <select name="level">
                <option value="">Semua Level</option>
                <option value="N5" <?php if ($level == 'N5') echo 'selected'; ?>>JLPT N5</option>
                <option value="N4" <?php if ($level == 'N4') echo 'selected'; ?>>JLPT N4</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if ($level !== '' || $cari !== ''): ?>
                <a href="bunpou.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card bunpou-card">
                <div class="page-header" style="margin-bottom: 8px;">
                    <div>
                        <span class="badge badge-info"><?php echo htmlspecialchars($row['level']); ?></span>
                        <strong style="font-size: 18px; margin-left: 6px; color: #162b49;"><?php echo htmlspecialchars($row['judul_pola']); ?></strong>
                    </div>
                    <div style="font-size: 12px; color: #5c667a;">
                        Oleh: <?php echo $row['penulis'] ? htmlspecialchars($row['penulis']) : 'Sistem'; ?>
                        <?php if ($is_logged_in && (int)$row['user_id'] === $user_id): ?>
                            &nbsp;<a href="edit_bunpou.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="bunpou.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus catatan pola kalimat ini?')">Hapus</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="rumus-box jp-text">Pola: <?php echo htmlspecialchars($row['rumus']); ?></div>
                <p style="font-size: 14px; margin-bottom: 8px;"><?php echo nl2br(htmlspecialchars($row['penjelasan'])); ?></p>
                <div class="contoh-box">
                    <div class="jp-text"><strong>Contoh:</strong> <?php echo htmlspecialchars($row['contoh_jp']); ?></div>
                    <div style="font-size: 13px; color: #5c667a; margin-top: 2px;">Artinya: <?php echo htmlspecialchars($row['contoh_id']); ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>Belum ada catatan pola kalimat yang sesuai.</p>
        </div>
    <?php endif; ?>
</main>

</body>
</html>