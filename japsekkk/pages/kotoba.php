<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;

if ($is_logged_in && isset($_GET['toggle'])) {
    $kotoba_id = (int)$_GET['toggle'];
    if ($kotoba_id > 0) {
        $cek = mysqli_query($conn, "SELECT id, status_hafal FROM user_kotoba WHERE user_id = $user_id AND kotoba_id = $kotoba_id");
        if ($cek && $row_cek = mysqli_fetch_assoc($cek)) {
            $baru = $row_cek['status_hafal'] ? 0 : 1;
            mysqli_query($conn, "UPDATE user_kotoba SET status_hafal = $baru WHERE id = " . (int)$row_cek['id']);
        } else {
            mysqli_query($conn, "INSERT INTO user_kotoba (user_id, kotoba_id, status_hafal) VALUES ($user_id, $kotoba_id, 1)");
        }
    }
    header("Location: kotoba.php");
    exit;
}

if ($is_logged_in && isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];
    if ($hapus_id > 0) {
        mysqli_query($conn, "DELETE FROM kotoba WHERE id = $hapus_id AND user_id = $user_id");
    }
    header("Location: kotoba.php");
    exit;
}

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$where = [];
if ($kategori !== '') {
    $kategori_safe = mysqli_real_escape_string($conn, $kategori);
    $where[] = "k.kategori = '$kategori_safe'";
}
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($conn, $cari);
    $where[] = "(k.kanji LIKE '%$cari_safe%' OR k.hiragana LIKE '%$cari_safe%' OR k.arti LIKE '%$cari_safe%')";
}
if ($is_logged_in && $status === 'hafal') {
    $where[] = "uk.status_hafal = 1";
} elseif ($is_logged_in && $status === 'belum') {
    $where[] = "(uk.status_hafal IS NULL OR uk.status_hafal = 0)";
}

$sql = "SELECT k.*, u.nama AS penyumbang, u.role AS role_penyumbang, COALESCE(uk.status_hafal, 0) AS sudah_hafal
        FROM kotoba k
        LEFT JOIN users u ON k.user_id = u.id
        LEFT JOIN user_kotoba uk ON k.id = uk.kotoba_id AND uk.user_id = $user_id";

if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY k.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Kotoba - Japan Sekai</title>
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
        <h1>Bank Atarashii Kotoba</h1>
        <div class="hero-actions">
            <a href="flashcard.php" class="btn btn-secondary">Mode Flashcard</a>
            <?php if ($is_logged_in): ?>
                <a href="tambah_kotoba.php" class="btn btn-primary">+ Tambah Kotoba</a>
            <?php else: ?>
                <a href="../auth/login.php" class="btn btn-primary">Masuk untuk Tandai Hafalan</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="kotoba.php" class="filter-bar">
            <input type="text" name="cari" placeholder="Cari kanji, hiragana, arti..." value="<?php echo htmlspecialchars($cari); ?>">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Kata Benda" <?php if ($kategori == 'Kata Benda') echo 'selected'; ?>>Kata Benda</option>
                <option value="Kata Kerja" <?php if ($kategori == 'Kata Kerja') echo 'selected'; ?>>Kata Kerja</option>
                <option value="Kata Sifat" <?php if ($kategori == 'Kata Sifat') echo 'selected'; ?>>Kata Sifat</option>
                <option value="Lainnya" <?php if ($kategori == 'Lainnya') echo 'selected'; ?>>Lainnya</option>
            </select>
            <?php if ($is_logged_in): ?>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="hafal" <?php if ($status == 'hafal') echo 'selected'; ?>>Sudah Hafal</option>
                    <option value="belum" <?php if ($status == 'belum') echo 'selected'; ?>>Belum Hafal</option>
                </select>
            <?php endif; ?>
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if ($kategori !== '' || $cari !== '' || $status !== ''): ?>
                <a href="kotoba.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kanji</th>
                    <th>Hiragana</th>
                    <th>Arti</th>
                    <th>Kategori</th>
                    <th>Penyumbang</th>
                    <?php if ($is_logged_in): ?>
                        <th>Hafalan Saya</th>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="jp-text"><?php echo htmlspecialchars($row['kanji']); ?></td>
                            <td class="jp-text"><?php echo htmlspecialchars($row['hiragana']); ?></td>
                            <td><?php echo htmlspecialchars($row['arti']); ?></td>
                            <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                            <td>
                                <?php if ($row['penyumbang']): ?>
                                    <?php echo htmlspecialchars($row['penyumbang']); ?>
                                <?php else: ?>
                                    Sistem
                                <?php endif; ?>
                            </td>
                            <?php if ($is_logged_in): ?>
                                <td>
                                    <a href="kotoba.php?toggle=<?php echo $row['id']; ?>" class="badge <?php echo $row['sudah_hafal'] ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo $row['sudah_hafal'] ? 'Hafal' : 'Belum'; ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if ((int)$row['user_id'] === $user_id): ?>
                                        <a href="edit_kotoba.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <a href="kotoba.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kotoba ini?')">Hapus</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo $is_logged_in ? '8' : '6'; ?>">Data kotoba tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>