<?php
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$pesan_sukses = '';
$pesan_error = '';

$res_user = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
$user_data = mysqli_fetch_assoc($res_user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['upload_foto'])) {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $pesan_error = "Pilih file gambar terlebih dahulu sebelum mengunggah.";
        } else {
            $file_tmp  = $_FILES['foto']['tmp_name'];
            $file_name = $_FILES['foto']['name'];
            $file_size = $_FILES['foto']['size'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $cek_gambar = @getimagesize($file_tmp);

            if (!in_array($ext, $ekstensi_valid) || $cek_gambar === false) {
                $pesan_error = "Format file harus berupa JPG, JPEG, PNG, atau WEBP.";
            } elseif ($file_size > 2 * 1024 * 1024) {
                $pesan_error = "Ukuran file maksimal adalah 2 MB.";
            } else {
                $folder_tujuan = dirname(__DIR__) . '/uploads/profil/';
                if (!is_dir($folder_tujuan)) {
                    @mkdir($folder_tujuan, 0777, true);
                }

                $nama_file_baru = 'profil_' . $user_id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($file_tmp, $folder_tujuan . $nama_file_baru)) {
                    if (!empty($user_data['foto']) && file_exists($folder_tujuan . $user_data['foto'])) {
                        @unlink($folder_tujuan . $user_data['foto']);
                    }
                    $nama_db = mysqli_real_escape_string($conn, $nama_file_baru);
                    mysqli_query($conn, "UPDATE users SET foto = '$nama_db' WHERE id = $user_id");
                    $_SESSION['foto'] = $nama_file_baru;
                    $user_data['foto'] = $nama_file_baru;
                    $pesan_sukses = "Foto profil berhasil diperbarui.";
                } else {
                    $pesan_error = "Gagal menyimpan file ke folder uploads/profil.";
                }
            }
        }
    } elseif (isset($_POST['hapus_foto'])) {
        $folder_tujuan = dirname(__DIR__) . '/uploads/profil/';
        if (!empty($user_data['foto']) && file_exists($folder_tujuan . $user_data['foto'])) {
            @unlink($folder_tujuan . $user_data['foto']);
        }
        mysqli_query($conn, "UPDATE users SET foto = NULL WHERE id = $user_id");
        $_SESSION['foto'] = null;
        $user_data['foto'] = null;
        $pesan_sukses = "Foto profil berhasil dihapus.";
    } elseif (isset($_POST['update_nama'])) {
        $nama_baru = trim($_POST['nama'] ?? '');
        if ($nama_baru === '') {
            $pesan_error = "Nama lengkap tidak boleh kosong.";
        } else {
            $nama_db = mysqli_real_escape_string($conn, $nama_baru);
            mysqli_query($conn, "UPDATE users SET nama = '$nama_db' WHERE id = $user_id");
            $_SESSION['nama'] = $nama_baru;
            $user_data['nama'] = $nama_baru;
            $pesan_sukses = "Nama profil berhasil diperbarui.";
        }
    }
}

$hafal_user = 0;
$kuis_user = 0;
$rata_user = 0;

$res_hafal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user_kotoba WHERE user_id = $user_id AND status_hafal = 1");
if ($res_hafal && $rh = mysqli_fetch_assoc($res_hafal)) {
    $hafal_user = (int)$rh['total'];
}

$res_kuis = mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(AVG(skor), 0) AS rata FROM riwayat_kuis WHERE user_id = $user_id");
if ($res_kuis && $rk = mysqli_fetch_assoc($res_kuis)) {
    $kuis_user = (int)$rk['jml'];
    $rata_user = round((float)$rk['rata']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Japan Sekai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="kana.php">Kana</a></li>
            <li><a href="kanji.php">Kanji N5</a></li>
            <li><a href="kotoba.php">Kotoba</a></li>
            <li><a href="bunpou.php">Bunpou</a></li>
            <li><a href="bank_soal.php">Bank Soal</a></li>
            <li><a href="kuis.php">Arena Kuis</a></li>
            <li class="nav-user">
                <a href="profil.php" class="nav-profile-link active">
                    <?php echo tampilAvatar($user_data['foto'] ?? '', $user_data['nama'], '../', 'avatar-nav'); ?>
                    <span><?php echo htmlspecialchars($user_data['nama']); ?></span>
                </a>
            </li>
            <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    <div class="page-header">
        <h1>Profil Akun Pengguna</h1>
        <span class="badge badge-info">Anggota Ekskul</span>
    </div>

    <?php if ($pesan_sukses !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($pesan_sukses); ?></div>
    <?php endif; ?>

    <?php if ($pesan_error !== ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($pesan_error); ?></div>
    <?php endif; ?>

    <div class="profil-grid">
        <div class="card profil-card-center">
            <div class="profil-avatar-wrap">
                <?php echo tampilAvatar($user_data['foto'] ?? '', $user_data['nama'], '../', 'avatar-lg'); ?>
            </div>
            <h2 style="font-size: 20px; color: #162b49; margin-bottom: 4px;"><?php echo htmlspecialchars($user_data['nama']); ?></h2>
            <p style="color: #64748b; font-size: 14px; margin-bottom: 16px;">@<?php echo htmlspecialchars($user_data['username']); ?></p>

            <form method="POST" enctype="multipart/form-data" class="profil-form">
                <label for="foto" style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; text-align: left;">
                    Unggah Foto Profil (JPG, PNG, WEBP &bull; Maks 2MB)
                </label>
                <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,.webp" required style="width: 100%; padding: 8px; border: 1px solid #cbd3e0; border-radius: 6px; margin-bottom: 12px; font-size: 13px;">
                <button type="submit" name="upload_foto" class="btn btn-primary" style="width: 100%;">Simpan Foto Profil</button>
            </form>

            <?php if (!empty($user_data['foto'])): ?>
                <form method="POST" style="margin-top: 10px;">
                    <button type="submit" name="hapus_foto" class="btn btn-secondary btn-sm" style="width: 100%;" onclick="return confirm('Hapus foto profil saat ini?');">Hapus Foto</button>
                </form>
            <?php endif; ?>
        </div>

        <div>
            <div class="card">
                <h2 style="font-size: 17px; color: #162b49; margin-bottom: 14px;">Informasi Akun</h2>
                <form method="POST">
                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($user_data['nama']); ?>" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd3e0; border-radius: 6px; font-size: 14px;">
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Username</label>
                        <input type="text" value="@<?php echo htmlspecialchars($user_data['username']); ?>" disabled style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; background: #f8fafc; color: #64748b;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Bergabung Sejak</label>
                        <input type="text" value="<?php echo date('d M Y, H:i', strtotime($user_data['created_at'])); ?>" disabled style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; background: #f8fafc; color: #64748b;">
                    </div>
                    <button type="submit" name="update_nama" class="btn btn-primary">Perbarui Nama</button>
                </form>
            </div>

            <?php if (true): ?>
                <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 0;">
                    <div class="card stat-card">
                        <h3>Kotoba Hafal</h3>
                        <div class="number"><?php echo $hafal_user; ?></div>
                    </div>
                    <div class="card stat-card">
                        <h3>Kuis Selesai</h3>
                        <div class="number"><?php echo $kuis_user; ?>x</div>
                    </div>
                    <div class="card stat-card">
                        <h3>Rata-rata Skor</h3>
                        <div class="number"><?php echo $rata_user; ?>%</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>