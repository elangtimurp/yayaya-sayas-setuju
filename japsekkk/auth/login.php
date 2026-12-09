<?php
include '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['username'] ?? '');
    $username_val = $identifier;
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($identifier === '' || $password === '') {
        $error = "Username/nama dan password wajib diisi.";
    } else {
        $id_safe = mysqli_real_escape_string($conn, strtolower($identifier));
        $result = mysqli_query($conn, "SELECT * FROM users WHERE LOWER(username) = '$id_safe' OR LOWER(nama) = '$id_safe'");

        $matched_user = null;
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row['password'])) {
                    $matched_user = $row;
                    break;
                }
            }
        }

        if ($matched_user) {
            $_SESSION['user_id'] = $matched_user['id'];
            $_SESSION['nama'] = $matched_user['nama'];
            $_SESSION['username'] = $matched_user['username'];
            $_SESSION['role'] = $matched_user['role'] ?? 'siswa';
            $_SESSION['foto'] = $matched_user['foto'] ?? '';

            if ($remember) {
                setcookie(session_name(), session_id(), time() + (60 * 60 * 24 * 30), '/');
            }

            header("Location: ../index.php");
            exit;
        } else {
            $error = "Username/nama atau password belum cocok. Coba periksa kembali.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Japan Sekai Ekskul</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-badge"><span class="jp-dot">&#9679;</span> 日本世界 &bull; Ekskul Bahasa Jepang</span>
            <h1>Japan Sekai</h1>
            <p class="subtitle">Masuk dengan akun anggota ekskul untuk menyimpan progres hafalan, kuis, dan leaderboard.</p>
        </div>

        <div class="auth-tabs">
            <a href="login.php" class="auth-tab active">Masuk</a>
            <a href="register.php" class="auth-tab">Daftar Akun</a>
        </div>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">Pendaftaran berhasil! Silakan masuk dengan akun barumu.</div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="login-username">Username atau Nama</label>
                <input type="text" id="login-username" name="username" placeholder="Contoh: elang_jp atau Elang" value="<?php echo htmlspecialchars($username_val); ?>" autocomplete="username" required autofocus>
                <span class="input-hint">Fleksibel: bisa pakai username atau nama panggilan yang terdaftar.</span>
            </div>

            <div class="form-group">
                <label for="login-password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="login-password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('login-password', this)" aria-label="Tampilkan atau sembunyikan password">Lihat</button>
                </div>
            </div>

            <div class="auth-options">
                <label class="remember-label">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya (30 hari)</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk ke Ekskul</button>
        </form>

        <div class="auth-divider">atau</div>

        <a href="../index.php" class="btn-guest">Jelajahi Materi Tanpa Login (Tamu)</a>

        <p class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar gratis di sini</a>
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