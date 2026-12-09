<?php
$koneksi_path = __DIR__ . '/config/koneksi.php';
if (!file_exists($koneksi_path)) {
    die("File config/koneksi.php tidak ditemukan. Pastikan folder 'config' berisi file 'koneksi.php' sejajar dengan index.php.");
}
include $koneksi_path;

function ambilAngka($conn, $sql, $kolom) {
    $res = mysqli_query($conn, $sql);
    if ($res && $row = mysqli_fetch_assoc($res)) {
        return (int)$row[$kolom];
    }
    return 0;
}

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;

$total_kotoba = ambilAngka($conn, "SELECT COUNT(*) AS total FROM kotoba", "total");
$total_bunpou = ambilAngka($conn, "SELECT COUNT(*) AS total FROM materi_bunpou", "total");
$total_soal   = ambilAngka($conn, "SELECT COUNT(*) AS total FROM soal_kuis", "total");
$total_user   = ambilAngka($conn, "SELECT COUNT(*) AS total FROM users ", "total");

$hafal_user = 0;
$kuis_user = 0;
$rata_user = 0;

if ($is_logged_in) {
    $hafal_user = ambilAngka($conn, "SELECT COUNT(*) AS total FROM user_kotoba WHERE user_id = $user_id AND status_hafal = 1", "total");
    $res_kuis = mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(AVG(skor), 0) AS rata FROM riwayat_kuis WHERE user_id = $user_id");
    if ($res_kuis && $stat_kuis = mysqli_fetch_assoc($res_kuis)) {
        $kuis_user = (int)$stat_kuis['jml'];
        $rata_user = round((float)$stat_kuis['rata']);
    }
}

$leaderboard = mysqli_query($conn, "
    SELECT u.id, u.nama, u.username, u.foto, COUNT(r.id) AS total_main, COALESCE(SUM(r.skor), 0) AS total_poin, COALESCE(ROUND(AVG(r.skor)), 0) AS rata_skor
    FROM users u
    LEFT JOIN riwayat_kuis r ON u.id = r.user_id
        GROUP BY u.id, u.nama, u.username, u.foto
    ORDER BY total_poin DESC, rata_skor DESC, u.id ASC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Japan Sekai - Kurikulum Lengkap JLPT N5</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Beranda</a></li>
            <li><a href="pages/kana.php">Kana</a></li>
            <li><a href="pages/kanji.php">Kanji N5</a></li>
            <li><a href="pages/kotoba.php">Kotoba</a></li>
            <li><a href="pages/bunpou.php">Bunpou</a></li>
            <li><a href="pages/bank_soal.php">Bank Soal</a></li>
            <li><a href="pages/kuis.php">Arena Kuis</a></li>
            <?php if ($is_logged_in): ?>
                <li class="nav-user">
                    <a href="pages/profil.php" class="nav-profile-link">
                        <?php echo tampilAvatar($_SESSION['foto'] ?? '', $_SESSION['nama'], '', 'avatar-nav'); ?>
                        <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                    </a>
                </li>
                <li><a href="auth/logout.php">Keluar</a></li>
            <?php else: ?>
                <li><a href="auth/login.php">Masuk</a></li>
                <li><a href="auth/register.php">Daftar</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="hero-header">
        <div>
            <h1>Japan Sekai &bull; JLPT N5</h1>
            <p>Platform belajar bahasa Jepang kurikulum lengkap JLPT N5: Huruf Kana, 103 Kanji Wajib, <?php echo $total_kotoba; ?> Kotoba Inti, <?php echo $total_bunpou; ?> Pola Kalimat Bunpou, serta <?php echo $total_soal; ?> Soal Standar Ujian.</p>
        </div>
        <div class="hero-actions">
            <?php if ($is_logged_in): ?>
                <a href="pages/kuis.php" class="btn btn-light">Mulai Latihan Kuis</a>
                <a href="pages/flashcard.php" class="btn btn-outline-light">Mode Flashcard</a>
                <a href="pages/profil.php" class="btn btn-outline-light">Profil &amp; Foto</a>
            <?php else: ?>
                <a href="auth/register.php" class="btn btn-light">Daftar Sekarang</a>
                <a href="auth/login.php" class="btn btn-outline-light">Masuk Akun</a>
                <a href="pages/kanji.php" class="btn btn-outline-light">Silabus Kanji N5</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($is_logged_in): ?>
        <div class="stats-grid">
            <div class="card stat-card">
                <h3>Kotoba Dihafal</h3>
                <div class="number"><?php echo $hafal_user; ?> / <?php echo $total_kotoba; ?></div>
            </div>
            <div class="card stat-card">
                <h3>Kuis Dikerjakan</h3>
                <div class="number"><?php echo $kuis_user; ?>x</div>
            </div>
            <div class="card stat-card">
                <h3>Rata-rata Skor Kamu</h3>
                <div class="number"><?php echo $rata_user; ?>%</div>
            </div>
            <div class="card stat-card">
                <h3>Total Materi &amp; Soal N5</h3>
                <div class="number"><?php echo ($total_bunpou + $total_soal + 103); ?></div>
            </div>
        </div>

    <?php else: ?>
        <div class="stats-grid">
            <div class="card stat-card">
                <h3>Bank Kotoba N5</h3>
                <div class="number"><?php echo $total_kotoba; ?></div>
            </div>
            <div class="card stat-card">
                <h3>Pola Bunpou N5</h3>
                <div class="number"><?php echo $total_bunpou; ?></div>
            </div>
            <div class="card stat-card">
                <h3>Bank Soal Ujian</h3>
                <div class="number"><?php echo $total_soal; ?></div>
            </div>
            <div class="card stat-card">
                <h3>Pelajar Terdaftar</h3>
                <div class="number"><?php echo $total_user; ?></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="page-header">
            <h2 style="font-size: 18px; color: #162b49;">Peta Materi Kurikulum JLPT N5</h2>
            <span class="badge badge-info">Silabus Lengkap</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Modul Pelajaran</th>
                    <th>Cakupan Materi JLPT N5</th>
                    <th>Akses Cepat</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1. Huruf Kana</strong></td>
                    <td>Hiragana &amp; Katakana (Gojuon, Dakuten, Yoon, Sokuon, Chouon, dan Katakana Serapan)</td>
                    <td><a href="pages/kana.php" class="btn btn-secondary btn-sm">Buka Kana</a></td>
                </tr>
                <tr>
                    <td><strong>2. Kanji, Bilangan &amp; Konjugasi</strong></td>
                    <td>103 Kanji Wajib N5 (Onyomi &amp; Kunyomi), Jam/Menit, Tanggal 1–31, Josuushi, serta Tabel Konjugasi KK &amp; KS</td>
                    <td><a href="pages/kanji.php" class="btn btn-secondary btn-sm">Buka Kanji N5</a></td>
                </tr>
                <tr>
                    <td><strong>3. Bank Atarashii Kotoba</strong></td>
                    <td><?php echo $total_kotoba; ?> Kosakata Inti (Kata Benda, Kata Kerja Gol. 1–3, Kata Sifat-i/na, Kata Keterangan) + Kartu Hafalan</td>
                    <td>
                        <a href="pages/kotoba.php" class="btn btn-secondary btn-sm">Daftar Kotoba</a>
                        <a href="pages/flashcard.php" class="btn btn-primary btn-sm">Flashcard</a>
                    </td>
                </tr>
                <tr>
                    <td><strong>4. Pola Kalimat Bunpou</strong></td>
                    <td><?php echo $total_bunpou; ?> Pola Tata Bahasa Inti N5 (setara Bab 1–25) lengkap dengan rumus dan contoh kalimat</td>
                    <td><a href="pages/bunpou.php" class="btn btn-secondary btn-sm">Buka Bunpou</a></td>
                </tr>
                <tr>
                    <td><strong>5. Bank Soal &amp; Simulasi Kuis</strong></td>
                    <td><?php echo $total_soal; ?> Soal Ujian (Kanji Yomi, Hyoki, Bunmyaku, Sinonim Ruigi, Partikel, Soal Bintang ★, dan Wacana)</td>
                    <td>
                        <a href="pages/bank_soal.php" class="btn btn-secondary btn-sm">Lihat Soal</a>
                        <a href="pages/kuis.php" class="btn btn-primary btn-sm">Mulai Kuis</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 style="font-size: 18px; color: #162b49;">Leaderboard Peringkat Pelajar</h2>
            <a href="pages/kuis.php" class="btn btn-primary btn-sm">Kejar Poin Kuis</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Pelajar</th>
                    <th>Username</th>
                    <th>Jumlah Kuis</th>
                    <th>Rata-rata</th>
                    <th>Total Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($leaderboard && mysqli_num_rows($leaderboard) > 0): ?>
                    <?php $rank = 1; while ($row = mysqli_fetch_assoc($leaderboard)): ?>
                        <tr>
                            <td>
                                <?php if ($rank === 1): ?>
                                    <span class="badge badge-success">#1 Juara</span>
                                <?php elseif ($rank <= 3): ?>
                                    <span class="badge badge-info">#<?php echo $rank; ?></span>
                                <?php else: ?>
                                    #<?php echo $rank; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="user-cell">
                                    <?php echo tampilAvatar($row['foto'], $row['nama'], '', 'avatar-sm'); ?>
                                    <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                </div>
                            </td>
                            <td>@<?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo $row['total_main']; ?>x</td>
                            <td><?php echo $row['rata_skor']; ?>%</td>
                            <td><strong><?php echo $row['total_poin']; ?> pts</strong></td>
                        </tr>
                        <?php $rank++; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada pelajar terdaftar. Jadilah yang pertama mendaftar!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($is_logged_in): ?>
        <?php
        $riwayat = mysqli_query($conn, "SELECT * FROM riwayat_kuis WHERE user_id = $user_id ORDER BY tanggal DESC LIMIT 5");
        ?>
        <div class="card">
            <div class="page-header">
                <h2 style="font-size: 18px; color: #162b49;">Riwayat Latihan Terakhir Kamu</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Benar</th>
                        <th>Skor</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($riwayat && mysqli_num_rows($riwayat) > 0): ?>
                        <?php $no = 1; while ($r = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($r['kategori']); ?></td>
                                <td><?php echo $r['benar']; ?> / <?php echo $r['total_soal']; ?></td>
                                <td>
                                    <span class="badge <?php echo $r['skor'] >= 70 ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo $r['skor']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d-m-Y H:i', strtotime($r['tanggal'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Kamu belum pernah mengerjakan kuis. Yuk coba sekarang!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

</body>
</html>