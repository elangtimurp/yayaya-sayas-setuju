<?php
include '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$nama_val = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    $nama_val = $nama;
    $username_val = $username;

    if ($nama === '' || $username === '' || $password === '') {
        $error = "Nama, username, dan password wajib diisi.";
    } elseif (!preg_match('/^[a-z0-9_]{3,20}$/', $username)) {
        $error = "Username hanya boleh huruf kecil, angka, atau underscore (3-20 karakter).";
    } elseif (strlen($password) < 5) {
        $error = "Password minimal 5 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $username_safe = mysqli_real_escape_string($conn, $username);
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username_safe'");
        if ($cek && mysqli_num_rows($cek) > 0) {
            $error = "Username sudah dipakai, silakan pilih yang lain.";
        } else {
            $nama_safe = mysqli_real_escape_string($conn, $nama);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'siswa';
            $query = "INSERT INTO users (nama, username, password, role) VALUES ('$nama_safe', '$username_safe', '$hash', '$role')";
            if (mysqli_query($conn, $query)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Japan Sekai Ekskul</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-badge"><span class="jp-dot">&#9679;</span> 日本世界 &bull; Ekskul Bahasa Jepang</span>
            <h1>Japan Sekai</h1>
            <p class="subtitle">Daftar gratis untuk semua anggota ekskul agar progres belajar dan skor kuis tersimpan.</p>
        </div>

        <div class="auth-tabs">
            <a href="login.php" class="auth-tab">Masuk</a>
            <a href="register.php" class="auth-tab active">Daftar Akun</a>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="reg-nama">Nama Lengkap / Panggilan</label>
                <input type="text" id="reg-nama" name="nama" placeholder="Contoh: Elang" value="<?php echo htmlspecialchars($nama_val); ?>" autocomplete="name" required autofocus>
            </div>

            <div class="form-group">
                <label for="reg-username">Username</label>
                <input type="text" id="reg-username" name="username" placeholder="Contoh: elang_jp" value="<?php echo htmlspecialchars($username_val); ?>" autocomplete="username" required>
                <span class="input-hint">Gunakan huruf kecil, angka, atau underscore (3–20 karakter).</span>
            </div>

            <div class="form-group">
                <label for="reg-password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="reg-password" name="password" placeholder="Minimal 5 karakter" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('reg-password', this)" aria-label="Tampilkan atau sembunyikan password">Lihat</button>
                </div>
            </div>

            <div class="form-group">
                <label for="reg-konfirmasi">Ulangi Password</label>
                <div class="password-wrap">
                    <input type="password" id="reg-konfirmasi" name="konfirmasi" placeholder="Ketik ulang password" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('reg-konfirmasi', this)" aria-label="Tampilkan atau sembunyikan konfirmasi password">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>

        <div class="auth-divider">atau</div>

        <a href="../index.php" class="btn-guest">Jelajahi Materi Tanpa Login (Tamu)</a>

        <p class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
function togglePass(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Tutup';
    } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
    }
}
</script>

</body>
</html>