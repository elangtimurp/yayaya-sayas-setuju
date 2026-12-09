<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;

if ($is_logged_in && isset($_GET['hapus'])) {
    $hapus_id = (int)$_GET['hapus'];
    if ($hapus_id > 0) {
        mysqli_query($conn, "DELETE FROM soal_kuis WHERE id = $hapus_id AND user_id = $user_id");
    }
    header("Location: bank_soal.php");
    exit;
}

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$where = [];
if ($kategori !== '') {
    $kategori_safe = mysqli_real_escape_string($conn, $kategori);
    $where[] = "s.kategori = '$kategori_safe'";
}
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($conn, $cari);
    $where[] = "(s.pertanyaan LIKE '%$cari_safe%' OR s.materi LIKE '%$cari_safe%')";
}

$sql = "SELECT s.*, u.nama AS pembuat, u.role AS role_pembuat FROM soal_kuis s LEFT JOIN users u ON s.user_id = u.id";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY s.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Soal Kuis - Japan Sekai</title>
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
        <h1>Bank Soal Latihan</h1>
        <?php if ($is_logged_in): ?>
            <a href="tambah_soal.php" class="btn btn-primary">+ Sumbang Soal</a>
        <?php endif; ?>
    </div>

    <div class="card">
        <form method="GET" action="bank_soal.php" class="filter-bar">
            <input type="text" name="cari" placeholder="Cari soal atau topik..." value="<?php echo htmlspecialchars($cari); ?>">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Bunpou" <?php if ($kategori == 'Bunpou') echo 'selected'; ?>>Bunpou</option>
                <option value="Kotoba" <?php if ($kategori == 'Kotoba') echo 'selected'; ?>>Kotoba</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if ($kategori !== '' || $cari !== ''): ?>
                <a href="bank_soal.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Topik</th>
                    <th>Pertanyaan</th>
                    <th>Kunci</th>
                    <th>Penyumbang</th>
                    <?php if ($is_logged_in): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                        $kunci = $row['jawaban_benar'];
                        $kolom = 'opsi_' . strtolower($kunci);
                        $teks_kunci = isset($row[$kolom]) ? $row[$kolom] : '';
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><span class="badge badge-info"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['materi']); ?></td>
                            <td class="jp-text"><?php echo $row['pertanyaan']; ?></td>
                            <td class="jp-text">
                                <span class="badge badge-success"><?php echo $kunci . '. ' . htmlspecialchars($teks_kunci); ?></span>
                            </td>
                            <td>
                                <?php if ($row['pembuat']): ?>
                                    <?php echo htmlspecialchars($row['pembuat']); ?>
                                <?php else: ?>
                                    Sistem
                                <?php endif; ?>
                            </td>
                            <?php if ($is_logged_in): ?>
                                <td>
                                    <?php if ((int)$row['user_id'] === $user_id): ?>
                                        <a href="edit_soal.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <a href="bank_soal.php?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus soal ini?')">Hapus</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo $is_logged_in ? '7' : '6'; ?>">Data soal tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>