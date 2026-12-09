<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_japan_sekai";

$conn = @mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    $conn = mysqli_connect($host, $user, $pass);
    if (!$conn) {
        die("Koneksi MySQL gagal: " . mysqli_connect_error());
    }
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    mysqli_select_db($conn, $db);
}

mysqli_set_charset($conn, "utf8mb4");
mysqli_query($conn, "SET NAMES utf8mb4");
mysqli_query($conn, "ALTER DATABASE `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'siswa',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$cek_kolom = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'role'");
if ($cek_kolom && mysqli_num_rows($cek_kolom) === 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'siswa' AFTER password");
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS kotoba (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    kanji VARCHAR(50) NOT NULL,
    hiragana VARCHAR(100) NOT NULL,
    arti VARCHAR(150) NOT NULL,
    kategori ENUM('Kata Benda', 'Kata Kerja', 'Kata Sifat', 'Lainnya') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_kotoba (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kotoba_id INT NOT NULL,
    status_hafal TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY unique_user_kotoba (user_id, kotoba_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kotoba_id) REFERENCES kotoba(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS materi_bunpou (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    level VARCHAR(10) NOT NULL DEFAULT 'N5',
    judul_pola VARCHAR(120) NOT NULL,
    rumus VARCHAR(180) NOT NULL,
    penjelasan TEXT NOT NULL,
    contoh_jp VARCHAR(255) NOT NULL,
    contoh_id VARCHAR(255) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS soal_kuis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    kategori ENUM('Bunpou', 'Kotoba') NOT NULL,
    materi VARCHAR(80) NOT NULL,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(120) NOT NULL,
    opsi_b VARCHAR(120) NOT NULL,
    opsi_c VARCHAR(120) NOT NULL,
    opsi_d VARCHAR(120) NOT NULL,
    jawaban_benar CHAR(1) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS riwayat_kuis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori ENUM('Bunpou', 'Kotoba') NOT NULL,
    skor INT NOT NULL,
    benar INT NOT NULL,
    total_soal INT NOT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
foreach (['users', 'kotoba', 'user_kotoba', 'materi_bunpou', 'soal_kuis', 'riwayat_kuis'] as $tbl) {
    mysqli_query($conn, "ALTER TABLE `$tbl` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

foreach (['kotoba', 'materi_bunpou', 'soal_kuis'] as $tbl) {
    $cek_uid = mysqli_query($conn, "SHOW COLUMNS FROM `$tbl` LIKE 'user_id'");
    if ($cek_uid && mysqli_num_rows($cek_uid) === 0) {
        mysqli_query($conn, "ALTER TABLE `$tbl` ADD COLUMN user_id INT NULL AFTER id");
    }
}

function hitungBarisSistem($conn, $tabel) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$tabel` WHERE user_id IS NULL");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        return (int)$row['total'];
    }
    return 0;
}

$cek_rusak_kotoba = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kotoba WHERE kanji LIKE '%??%' OR hiragana LIKE '%??%'");
$rusak_kotoba = ($cek_rusak_kotoba && $rk = mysqli_fetch_assoc($cek_rusak_kotoba)) ? (int)$rk['jml'] : 0;

if ($rusak_kotoba > 0 || hitungBarisSistem($conn, 'kotoba') < 250) {
    mysqli_query($conn, "DELETE FROM kotoba WHERE user_id IS NULL OR kanji LIKE '%??%' OR hiragana LIKE '%??%'");
    mysqli_query($conn, "INSERT INTO kotoba (user_id, kanji, hiragana, arti, kategori) VALUES
        (NULL, '私', 'わたし', 'Saya', 'Kata Benda'),
        (NULL, 'あなた', 'あなた', 'Anda / Kamu', 'Kata Benda'),
        (NULL, '先生', 'せんせい', 'Guru / Pengajar', 'Kata Benda'),
        (NULL, '教師', 'きょうし', 'Guru (profesi sendiri)', 'Kata Benda'),
        (NULL, '学生', 'がくせい', 'Pelajar / Mahasiswa', 'Kata Benda'),
        (NULL, '会社員', 'かいしゃいん', 'Karyawan perusahaan', 'Kata Benda'),
        (NULL, '社員', 'しゃいん', 'Pegawai perusahaan', 'Kata Benda'),
        (NULL, '銀行員', 'ぎんこういん', 'Pegawai bank', 'Kata Benda'),
        (NULL, '医者', 'いしゃ', 'Dokter', 'Kata Benda'),
        (NULL, '大学', 'だいがく', 'Universitas', 'Kata Benda'),
        (NULL, '高校', 'こうこう', 'SMA', 'Kata Benda'),
        (NULL, '学校', 'がっこう', 'Sekolah', 'Kata Benda'),
        (NULL, '病院', 'びょういん', 'Rumah sakit', 'Kata Benda'),
        (NULL, '図書館', 'としょかん', 'Perpustakaan', 'Kata Benda'),
        (NULL, '郵便局', 'ゆうびんきょく', 'Kantor pos', 'Kata Benda'),
        (NULL, '銀行', 'ぎんこう', 'Bank', 'Kata Benda'),
        (NULL, '美術館', 'びじゅつかん', 'Museum seni', 'Kata Benda'),
        (NULL, '映画館', 'えいがかん', 'Bioskop', 'Kata Benda'),
        (NULL, '駅', 'えき', 'Stasiun', 'Kata Benda'),
        (NULL, '空港', 'くうこう', 'Bandara', 'Kata Benda'),
        (NULL, '教室', 'きょうしつ', 'Ruang kelas', 'Kata Benda'),
        (NULL, '食堂', 'しょくどう', 'Kantin / Ruang makan', 'Kata Benda'),
        (NULL, '事務所', 'じむしょ', 'Kantor administrasi', 'Kata Benda'),
        (NULL, '会議室', 'かいぎしつ', 'Ruang rapat', 'Kata Benda'),
        (NULL, '受付', 'うけつけ', 'Meja resepsionis', 'Kata Benda'),
        (NULL, '部屋', 'へや', 'Kamar / Ruangan', 'Kata Benda'),
        (NULL, '庭', 'にわ', 'Halaman / Taman rumah', 'Kata Benda'),
        (NULL, '玄関', 'げんかん', 'Pintu masuk rumah (Genkan)', 'Kata Benda'),
        (NULL, '台所', 'だいどころ', 'Dapur', 'Kata Benda'),
        (NULL, 'お風呂', 'おふろ', 'Kamar mandi / Bak mandi', 'Kata Benda'),
        (NULL, '本', 'ほん', 'Buku', 'Kata Benda'),
        (NULL, '辞書', 'じしょ', 'Kamus', 'Kata Benda'),
        (NULL, '雑誌', 'ざっし', 'Majalah', 'Kata Benda'),
        (NULL, '新聞', 'しんぶん', 'Koran', 'Kata Benda'),
        (NULL, 'ノート', 'ノート', 'Buku catatan', 'Kata Benda'),
        (NULL, '手帳', 'てちょう', 'Buku agenda saku', 'Kata Benda'),
        (NULL, '名刺', 'めいし', 'Kartu nama', 'Kata Benda'),
        (NULL, '鉛筆', 'えんぴつ', 'Pensil', 'Kata Benda'),
        (NULL, '時計', 'とけい', 'Jam tangan / Jam dinding', 'Kata Benda'),
        (NULL, '傘', 'かさ', 'Payung', 'Kata Benda'),
        (NULL, '鞄', 'かばん', 'Tas', 'Kata Benda'),
        (NULL, '靴', 'くつ', 'Sepatu', 'Kata Benda'),
        (NULL, '靴下', 'くつした', 'Kaus kaki', 'Kata Benda'),
        (NULL, '眼鏡', 'めがね', 'Kacamata', 'Kata Benda'),
        (NULL, '帽子', 'ぼうし', 'Topi', 'Kata Benda'),
        (NULL, '洋服', 'ようふく', 'Pakaian gaya Barat', 'Kata Benda'),
        (NULL, '着物', 'きもの', 'Kimono (pakaian tradisional)', 'Kata Benda'),
        (NULL, '鍵', 'かぎ', 'Kunci', 'Kata Benda'),
        (NULL, '机', 'つくえ', 'Meja tulis', 'Kata Benda'),
        (NULL, '椅子', 'いす', 'Kursi', 'Kata Benda'),
        (NULL, '冷蔵庫', 'れいぞうこ', 'Kulkas', 'Kata Benda'),
        (NULL, '自転車', 'じてんしゃ', 'Sepeda', 'Kata Benda'),
        (NULL, '自動車', 'じどうしゃ', 'Mobil', 'Kata Benda'),
        (NULL, '電車', 'でんしゃ', 'Kereta listrik', 'Kata Benda'),
        (NULL, '地下鉄', 'ちかてつ', 'Kereta bawah tanah', 'Kata Benda'),
        (NULL, '新幹線', 'しんかんせん', 'Kereta cepat Shinkansen', 'Kata Benda'),
        (NULL, '飛行機', 'ひこうき', 'Pesawat terbang', 'Kata Benda'),
        (NULL, '船', 'ふね', 'Kapal laut', 'Kata Benda'),
        (NULL, '切符', 'きっぷ', 'Tiket / Karcis', 'Kata Benda'),
        (NULL, '手紙', 'てがみ', 'Surat', 'Kata Benda'),
        (NULL, '切手', 'きって', 'Prangko', 'Kata Benda'),
        (NULL, '封筒', 'ふうとう', 'Amplop', 'Kata Benda'),
        (NULL, '荷物', 'にもつ', 'Barang bawaan / Paket', 'Kata Benda'),
        (NULL, 'お金', 'おかね', 'Uang', 'Kata Benda'),
        (NULL, '財布', 'さいふ', 'Dompet', 'Kata Benda'),
        (NULL, '食べ物', 'たべもの', 'Makanan', 'Kata Benda'),
        (NULL, '飲み物', 'のみもの', 'Minuman', 'Kata Benda'),
        (NULL, '果物', 'くだもの', 'Buah-buahan', 'Kata Benda'),
        (NULL, '野菜', 'やさい', 'Sayuran', 'Kata Benda'),
        (NULL, '肉', 'にく', 'Daging', 'Kata Benda'),
        (NULL, '魚', 'さかな', 'Ikan', 'Kata Benda'),
        (NULL, '卵', 'たまご', 'Telur', 'Kata Benda'),
        (NULL, '牛乳', 'ぎゅうにゅう', 'Susu sapi', 'Kata Benda'),
        (NULL, 'お茶', 'おちゃ', 'Teh hijau / Teh Jepang', 'Kata Benda'),
        (NULL, '紅茶', 'こうちゃ', 'Teh hitam', 'Kata Benda'),
        (NULL, '水', 'みず', 'Air putih', 'Kata Benda'),
        (NULL, 'お酒', 'おさけ', 'Minuman keras / Sake', 'Kata Benda'),
        (NULL, '朝ご飯', 'あさごはん', 'Sarapan pagi', 'Kata Benda'),
        (NULL, '昼ご飯', 'ひるごはん', 'Makan siang', 'Kata Benda'),
        (NULL, '晩ご飯', 'ばんごはん', 'Makan malam', 'Kata Benda'),
        (NULL, '家族', 'かぞく', 'Keluarga', 'Kata Benda'),
        (NULL, '両親', 'りょうしん', 'Kedua orang tua', 'Kata Benda'),
        (NULL, '父', 'ちち', 'Ayah (sendiri)', 'Kata Benda'),
        (NULL, 'お父さん', 'おとうさん', 'Ayah (orang lain / panggilan)', 'Kata Benda'),
        (NULL, '母', 'はは', 'Ibu (sendiri)', 'Kata Benda'),
        (NULL, 'お母さん', 'おかあさん', 'Ibu (orang lain / panggilan)', 'Kata Benda'),
        (NULL, '兄', 'あに', 'Kakak laki-laki (sendiri)', 'Kata Benda'),
        (NULL, 'お兄さん', 'おにいさん', 'Kakak laki-laki (orang lain)', 'Kata Benda'),
        (NULL, '姉', 'あね', 'Kakak perempuan (sendiri)', 'Kata Benda'),
        (NULL, 'お姉さん', 'おねえさん', 'Kakak perempuan (orang lain)', 'Kata Benda'),
        (NULL, '弟', 'おとうと', 'Adik laki-laki', 'Kata Benda'),
        (NULL, '妹', 'いもうと', 'Adik perempuan', 'Kata Benda'),
        (NULL, '友達', 'ともだち', 'Teman', 'Kata Benda'),
        (NULL, '外国人', 'がいこくじん', 'Orang asing', 'Kata Benda'),
        (NULL, '留学生', 'りゅうがくせい', 'Pelajar asing', 'Kata Benda'),
        (NULL, '天気', 'てんき', 'Cuaca', 'Kata Benda'),
        (NULL, '雨', 'あめ', 'Hujan', 'Kata Benda'),
        (NULL, '雪', 'ゆき', 'Salju', 'Kata Benda'),
        (NULL, '風', 'かぜ', 'Angin', 'Kata Benda'),
        (NULL, '空', 'そら', 'Langit', 'Kata Benda'),
        (NULL, '海', 'うみ', 'Laut / Pantai', 'Kata Benda'),
        (NULL, '山', 'やま', 'Gunung', 'Kata Benda'),
        (NULL, '川', 'かわ', 'Sungai', 'Kata Benda'),
        (NULL, '花', 'はな', 'Bunga', 'Kata Benda'),
        (NULL, '木', 'き', 'Pohon / Kayu', 'Kata Benda'),
        (NULL, '動物', 'どうぶつ', 'Hewan / Binatang', 'Kata Benda'),
        (NULL, '犬', 'いぬ', 'Anjing', 'Kata Benda'),
        (NULL, '猫', 'ねこ', 'Kucing', 'Kata Benda'),
        (NULL, '鳥', 'とり', 'Burung', 'Kata Benda'),
        (NULL, '宿題', 'しゅくだい', 'Pekerjaan rumah (PR)', 'Kata Benda'),
        (NULL, '試験', 'しけん', 'Ujian', 'Kata Benda'),
        (NULL, '質問', 'しつもん', 'Pertanyaan', 'Kata Benda'),
        (NULL, '答え', 'こたえ', 'Jawaban', 'Kata Benda'),
        (NULL, '意味', 'いみ', 'Arti / Makna', 'Kata Benda'),
        (NULL, '電話', 'でんわ', 'Telepon', 'Kata Benda'),
        (NULL, '電気', 'でんき', 'Listrik / Lampu', 'Kata Benda'),
        (NULL, '時間', 'じかん', 'Waktu / Durasi jam', 'Kata Benda'),
        (NULL, '今朝', 'けさ', 'Tadi pagi', 'Kata Benda'),
        (NULL, '今晩', 'こんばん', 'Malam ini', 'Kata Benda'),
        (NULL, '昨日', 'きのう', 'Kemarin', 'Kata Benda'),
        (NULL, '今日', 'きょう', 'Hari ini', 'Kata Benda'),
        (NULL, '明日', 'あした', 'Besok', 'Kata Benda'),
        (NULL, '明後日', 'あさって', 'Lusa', 'Kata Benda'),
        (NULL, '一昨日', 'おととい', 'Kemarin lusa', 'Kata Benda'),
        (NULL, '先週', 'せんしゅう', 'Minggu lalu', 'Kata Benda'),
        (NULL, '今週', 'こんしゅう', 'Minggu ini', 'Kata Benda'),
        (NULL, '来週', 'らいしゅう', 'Minggu depan', 'Kata Benda'),
        (NULL, '先月', 'せんげつ', 'Bulan lalu', 'Kata Benda'),
        (NULL, '今月', 'こんげつ', 'Bulan ini', 'Kata Benda'),
        (NULL, '来月', 'らいげつ', 'Bulan depan', 'Kata Benda'),
        (NULL, '去年', 'きょねん', 'Tahun lalu', 'Kata Benda'),
        (NULL, '今年', 'ことし', 'Tahun ini', 'Kata Benda'),
        (NULL, '来年', 'らいねん', 'Tahun depan', 'Kata Benda'),
        (NULL, '行く', 'いく', 'Pergi (Gol. 1)', 'Kata Kerja'),
        (NULL, '来る', 'くる', 'Datang (Gol. 3)', 'Kata Kerja'),
        (NULL, '帰る', 'かえる', 'Pulang (Gol. 1)', 'Kata Kerja'),
        (NULL, '起きる', 'おきる', 'Bangun tidur (Gol. 2)', 'Kata Kerja'),
        (NULL, '寝る', 'ねる', 'Tidur (Gol. 2)', 'Kata Kerja'),
        (NULL, '働く', 'はたらく', 'Bekerja (Gol. 1)', 'Kata Kerja'),
        (NULL, '休む', 'やすむ', 'Beristirahat / Libur (Gol. 1)', 'Kata Kerja'),
        (NULL, '勉強する', 'べんきょうする', 'Belajar (Gol. 3)', 'Kata Kerja'),
        (NULL, '終わる', 'おわる', 'Selesai (Gol. 1)', 'Kata Kerja'),
        (NULL, '始まる', 'はじまる', 'Mulai (Gol. 1)', 'Kata Kerja'),
        (NULL, '食べる', 'たべる', 'Makan (Gol. 2)', 'Kata Kerja'),
        (NULL, '飲む', 'のむ', 'Minum (Gol. 1)', 'Kata Kerja'),
        (NULL, '吸う', 'すう', 'Menghisap / Merokok (Gol. 1)', 'Kata Kerja'),
        (NULL, '見る', 'みる', 'Melihat / Menonton (Gol. 2)', 'Kata Kerja'),
        (NULL, '聞く', 'きく', 'Mendengar / Bertanya (Gol. 1)', 'Kata Kerja'),
        (NULL, '読む', 'よむ', 'Membaca (Gol. 1)', 'Kata Kerja'),
        (NULL, '書く', 'かく', 'Menulis (Gol. 1)', 'Kata Kerja'),
        (NULL, '話す', 'はなす', 'Berbicara (Gol. 1)', 'Kata Kerja'),
        (NULL, '言う', 'いう', 'Berkata (Gol. 1)', 'Kata Kerja'),
        (NULL, '買う', 'かう', 'Membeli (Gol. 1)', 'Kata Kerja'),
        (NULL, '売る', 'うる', 'Menjual (Gol. 1)', 'Kata Kerja'),
        (NULL, '撮る', 'とる', 'Mengambil foto (Gol. 1)', 'Kata Kerja'),
        (NULL, '会う', 'あう', 'Bertemu (Gol. 1)', 'Kata Kerja'),
        (NULL, '切る', 'きる', 'Memotong (Gol. 1)', 'Kata Kerja'),
        (NULL, '送る', 'おくる', 'Mengirim (Gol. 1)', 'Kata Kerja'),
        (NULL, 'あげる', 'あげる', 'Memberi (Gol. 2)', 'Kata Kerja'),
        (NULL, 'もらう', 'もらう', 'Menerima (Gol. 1)', 'Kata Kerja'),
        (NULL, '貸す', 'かす', 'Meminjamkan (Gol. 1)', 'Kata Kerja'),
        (NULL, '借りる', 'かりる', 'Meminjam (Gol. 2)', 'Kata Kerja'),
        (NULL, '教える', 'おしえる', 'Mengajar / Memberi tahu (Gol. 2)', 'Kata Kerja'),
        (NULL, '習う', 'ならう', 'Belajar dari orang lain (Gol. 1)', 'Kata Kerja'),
        (NULL, 'かける', 'かける', 'Menelepon / Memakai kacamata (Gol. 2)', 'Kata Kerja'),
        (NULL, '分かる', 'わかる', 'Mengerti / Paham (Gol. 1)', 'Kata Kerja'),
        (NULL, 'ある', 'ある', 'Ada benda mati (Gol. 1)', 'Kata Kerja'),
        (NULL, 'いる', 'いる', 'Ada makhluk hidup (Gol. 2)', 'Kata Kerja'),
        (NULL, '遊ぶ', 'あそぶ', 'Bermain (Gol. 1)', 'Kata Kerja'),
        (NULL, '泳ぐ', 'およぐ', 'Berenang (Gol. 1)', 'Kata Kerja'),
        (NULL, '迎える', 'むかえる', 'Menjemput (Gol. 2)', 'Kata Kerja'),
        (NULL, '疲れる', 'つかれる', 'Lelah (Gol. 2)', 'Kata Kerja'),
        (NULL, '出す', 'だす', 'Mengeluarkan / Mengirim surat (Gol. 1)', 'Kata Kerja'),
        (NULL, '入る', 'はいる', 'Masuk (Gol. 1)', 'Kata Kerja'),
        (NULL, '出る', 'でる', 'Keluar (Gol. 2)', 'Kata Kerja'),
        (NULL, '結婚する', 'けっこんする', 'Menikah (Gol. 3)', 'Kata Kerja'),
        (NULL, '買い物する', 'かいものする', 'Berbelanja (Gol. 3)', 'Kata Kerja'),
        (NULL, '散歩する', 'さんぽする', 'Jalan-jalan santai (Gol. 3)', 'Kata Kerja'),
        (NULL, 'つける', 'つける', 'Menyalakan lampu/AC (Gol. 2)', 'Kata Kerja'),
        (NULL, '消す', 'けす', 'Mematikan / Menghapus (Gol. 1)', 'Kata Kerja'),
        (NULL, '開ける', 'あける', 'Membuka (Gol. 2)', 'Kata Kerja'),
        (NULL, '閉める', 'しめる', 'Menutup (Gol. 2)', 'Kata Kerja'),
        (NULL, '急ぐ', 'いそぐ', 'Buru-buru (Gol. 1)', 'Kata Kerja'),
        (NULL, '待つ', 'まつ', 'Menunggu (Gol. 1)', 'Kata Kerja'),
        (NULL, '止める', 'とめる', 'Menghentikan / Memarkir (Gol. 2)', 'Kata Kerja'),
        (NULL, '曲がる', 'まがる', 'Berbelok (Gol. 1)', 'Kata Kerja'),
        (NULL, '持つ', 'もつ', 'Membawa / Memegang (Gol. 1)', 'Kata Kerja'),
        (NULL, '取る', 'とる', 'Mengambil (Gol. 1)', 'Kata Kerja'),
        (NULL, '手伝う', 'てつだう', 'Membantu (Gol. 1)', 'Kata Kerja'),
        (NULL, '呼ぶ', 'よぶ', 'Memanggil (Gol. 1)', 'Kata Kerja'),
        (NULL, '見せる', 'みせる', 'Memperlihatkan (Gol. 2)', 'Kata Kerja'),
        (NULL, '降る', 'ふる', 'Turun hujan/salju (Gol. 1)', 'Kata Kerja'),
        (NULL, '乗る', 'のる', 'Naik kendaraan (Gol. 1)', 'Kata Kerja'),
        (NULL, '降りる', 'おりる', 'Turun kendaraan (Gol. 2)', 'Kata Kerja'),
        (NULL, '乗り換える', 'のりかえる', 'Ganti kendaraan / Transit (Gol. 2)', 'Kata Kerja'),
        (NULL, '浴びる', 'あびる', 'Mandi shower (Gol. 2)', 'Kata Kerja'),
        (NULL, '入れる', 'いれる', 'Memasukkan (Gol. 2)', 'Kata Kerja'),
        (NULL, '覚える', 'おぼえる', 'Mengingat / Menghafal (Gol. 2)', 'Kata Kerja'),
        (NULL, '忘れる', 'わすれる', 'Lupa (Gol. 2)', 'Kata Kerja'),
        (NULL, 'なくす', 'なくす', 'Kehilangan (Gol. 1)', 'Kata Kerja'),
        (NULL, '払う', 'はらう', 'Membayar (Gol. 1)', 'Kata Kerja'),
        (NULL, '返す', 'かえす', 'Mengembalikan (Gol. 1)', 'Kata Kerja'),
        (NULL, '出かける', 'でかける', 'Pergi keluar rumah (Gol. 2)', 'Kata Kerja'),
        (NULL, '脱ぐ', 'ぬぐ', 'Melepas pakaian/sepatu (Gol. 1)', 'Kata Kerja'),
        (NULL, '着る', 'きる', 'Memakai baju atasan (Gol. 2)', 'Kata Kerja'),
        (NULL, '履く', 'はく', 'Memakai celana/sepatu (Gol. 1)', 'Kata Kerja'),
        (NULL, '被る', 'かぶる', 'Memakai topi (Gol. 1)', 'Kata Kerja'),
        (NULL, '大きい', 'おおきい', 'Besar (KS-i)', 'Kata Sifat'),
        (NULL, '小さい', 'ちいさい', 'Kecil (KS-i)', 'Kata Sifat'),
        (NULL, '新しい', 'あたらしい', 'Baru (KS-i)', 'Kata Sifat'),
        (NULL, '古い', 'ふるい', 'Lama / Tua benda (KS-i)', 'Kata Sifat'),
        (NULL, 'いい', 'いい', 'Bagus / Baik (KS-i)', 'Kata Sifat'),
        (NULL, '悪い', 'わるい', 'Buruk / Jelek (KS-i)', 'Kata Sifat'),
        (NULL, '暑い', 'あつい', 'Panas cuaca (KS-i)', 'Kata Sifat'),
        (NULL, '熱い', 'あつい', 'Panas benda/air (KS-i)', 'Kata Sifat'),
        (NULL, '寒い', 'さむい', 'Dingin cuaca (KS-i)', 'Kata Sifat'),
        (NULL, '冷たい', 'つめたい', 'Dingin benda/air (KS-i)', 'Kata Sifat'),
        (NULL, '難しい', 'むずかしい', 'Sulit (KS-i)', 'Kata Sifat'),
        (NULL, '易しい', 'やさしい', 'Mudah / Gampang (KS-i)', 'Kata Sifat'),
        (NULL, '高い', 'たかい', 'Mahal / Tinggi (KS-i)', 'Kata Sifat'),
        (NULL, '安い', 'やすい', 'Murah (KS-i)', 'Kata Sifat'),
        (NULL, '低い', 'ひくい', 'Rendah (KS-i)', 'Kata Sifat'),
        (NULL, '面白い', 'おもしろい', 'Menarik / Lucu (KS-i)', 'Kata Sifat'),
        (NULL, 'つまらない', 'つまらない', 'Membosankan (KS-i)', 'Kata Sifat'),
        (NULL, '美味しい', 'おいしい', 'Enak / Lezat (KS-i)', 'Kata Sifat'),
        (NULL, '不味い', 'まずい', 'Tidak enak (KS-i)', 'Kata Sifat'),
        (NULL, '忙しい', 'いそがしい', 'Sibuk (KS-i)', 'Kata Sifat'),
        (NULL, '楽しい', 'たのしい', 'Menyenangkan (KS-i)', 'Kata Sifat'),
        (NULL, '白い', 'しろい', 'Putih (KS-i)', 'Kata Sifat'),
        (NULL, '黒い', 'くろい', 'Hitam (KS-i)', 'Kata Sifat'),
        (NULL, '赤い', 'あかい', 'Merah (KS-i)', 'Kata Sifat'),
        (NULL, '青い', 'あおい', 'Biru (KS-i)', 'Kata Sifat'),
        (NULL, '近い', 'ちかい', 'Dekat (KS-i)', 'Kata Sifat'),
        (NULL, '遠い', 'とおい', 'Jauh (KS-i)', 'Kata Sifat'),
        (NULL, '速い', 'はやい', 'Cepat kecepatan (KS-i)', 'Kata Sifat'),
        (NULL, '早い', 'はやい', 'Cepat waktu / Awal (KS-i)', 'Kata Sifat'),
        (NULL, '遅い', 'おそい', 'Lambat / Terlambat (KS-i)', 'Kata Sifat'),
        (NULL, '多い', 'おおい', 'Banyak (KS-i)', 'Kata Sifat'),
        (NULL, '少ない', 'すくない', 'Sedikit (KS-i)', 'Kata Sifat'),
        (NULL, '暖かい', 'あたたかい', 'Hangat (KS-i)', 'Kata Sifat'),
        (NULL, '涼しい', 'すずしい', 'Sejuk (KS-i)', 'Kata Sifat'),
        (NULL, '甘い', 'あまい', 'Manis (KS-i)', 'Kata Sifat'),
        (NULL, '辛い', 'からい', 'Pedas (KS-i)', 'Kata Sifat'),
        (NULL, '重い', 'おもい', 'Berat (KS-i)', 'Kata Sifat'),
        (NULL, '軽い', 'かるい', 'Ringan (KS-i)', 'Kata Sifat'),
        (NULL, '広い', 'ひろい', 'Luas (KS-i)', 'Kata Sifat'),
        (NULL, '狭い', 'せまい', 'Sempit (KS-i)', 'Kata Sifat'),
        (NULL, '危ない', 'あぶない', 'Berbahaya (KS-i)', 'Kata Sifat'),
        (NULL, '若い', 'わかい', 'Muda (KS-i)', 'Kata Sifat'),
        (NULL, '長い', 'ながい', 'Panjang (KS-i)', 'Kata Sifat'),
        (NULL, '短い', 'みじかい', 'Pendek (KS-i)', 'Kata Sifat'),
        (NULL, '明るい', 'あかるい', 'Terang / Ceria (KS-i)', 'Kata Sifat'),
        (NULL, '暗い', 'くらい', 'Gelap (KS-i)', 'Kata Sifat'),
        (NULL, 'ハンサム', 'ハンサム', 'Tampan (KS-na)', 'Kata Sifat'),
        (NULL, '綺麗', 'きれい', 'Cantik / Bersih (KS-na)', 'Kata Sifat'),
        (NULL, '静か', 'しずか', 'Tenang / Sepi (KS-na)', 'Kata Sifat'),
        (NULL, '賑やか', 'にぎやか', 'Ramai / Meriah (KS-na)', 'Kata Sifat'),
        (NULL, '有名', 'ゆうめい', 'Terkenal (KS-na)', 'Kata Sifat'),
        (NULL, '親切', 'しんせつ', 'Ramah / Baik hati (KS-na)', 'Kata Sifat'),
        (NULL, '元気', 'げんき', 'Sehat / Bersemangat (KS-na)', 'Kata Sifat'),
        (NULL, '暇', 'ひま', 'Senggang / Luang (KS-na)', 'Kata Sifat'),
        (NULL, '便利', 'べんり', 'Praktis (KS-na)', 'Kata Sifat'),
        (NULL, '不便', 'ふべん', 'Tidak praktis (KS-na)', 'Kata Sifat'),
        (NULL, '素敵', 'すてき', 'Bagus sekali / Indah (KS-na)', 'Kata Sifat'),
        (NULL, '好き', 'すき', 'Suka (KS-na)', 'Kata Sifat'),
        (NULL, '嫌い', 'きらい', 'Benci / Tidak suka (KS-na)', 'Kata Sifat'),
        (NULL, '上手', 'じょうず', 'Pintar / Mahir (KS-na)', 'Kata Sifat'),
        (NULL, '下手', 'へた', 'Tidak mahir / Payah (KS-na)', 'Kata Sifat'),
        (NULL, '簡単', 'かんたん', 'Mudah / Sederhana (KS-na)', 'Kata Sifat'),
        (NULL, '大切', 'たいせつ', 'Penting / Berharga (KS-na)', 'Kata Sifat'),
        (NULL, '大丈夫', 'だいじょうぶ', 'Tidak apa-apa / Aman (KS-na)', 'Kata Sifat'),
        (NULL, 'いつも', 'いつも', 'Selalu', 'Lainnya'),
        (NULL, '時々', 'ときどき', 'Kadang-kadang', 'Lainnya'),
        (NULL, 'よく', 'よく', 'Sering / Dengan baik', 'Lainnya'),
        (NULL, 'あまり', 'あまり', 'Tidak begitu (+ negatif)', 'Lainnya'),
        (NULL, '全然', 'ぜんぜん', 'Sama sekali tidak (+ negatif)', 'Lainnya'),
        (NULL, 'とても', 'とても', 'Sangat', 'Lainnya'),
        (NULL, '少し', 'すこし', 'Sedikit', 'Lainnya'),
        (NULL, 'たくさん', 'たくさん', 'Banyak', 'Lainnya'),
        (NULL, 'もう', 'もう', 'Sudah / Lagi', 'Lainnya'),
        (NULL, 'まだ', 'まだ', 'Masih / Belum', 'Lainnya'),
        (NULL, '一緒に', 'いっしょに', 'Bersama-sama', 'Lainnya'),
        (NULL, '一人で', 'ひとりで', 'Sendirian', 'Lainnya'),
        (NULL, 'すぐ', 'すぐ', 'Segera / Langsung', 'Lainnya'),
        (NULL, 'ゆっくり', 'ゆっくり', 'Pelan-pelan / Santai', 'Lainnya'),
        (NULL, '真っ直ぐ', 'まっすぐ', 'Lurus', 'Lainnya'),
        (NULL, '大勢', 'おおぜい', 'Banyak orang', 'Lainnya'),
        (NULL, '全部', 'ぜんぶ', 'Semuanya', 'Lainnya'),
        (NULL, '一番', 'いちばん', 'Paling / Nomor satu', 'Lainnya'),
        (NULL, 'それから', 'それから', 'Setelah itu / Kemudian', 'Lainnya'),
        (NULL, 'しかし', 'しかし', 'Tetapi / Namun', 'Lainnya')");
}

$cek_rusak_bunpou = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM materi_bunpou WHERE judul_pola LIKE '%??%' OR contoh_jp LIKE '%??%'");
$rusak_bunpou = ($cek_rusak_bunpou && $rb = mysqli_fetch_assoc($cek_rusak_bunpou)) ? (int)$rb['jml'] : 0;

if ($rusak_bunpou > 0 || hitungBarisSistem($conn, 'materi_bunpou') < 50) {
    mysqli_query($conn, "DELETE FROM materi_bunpou WHERE user_id IS NULL OR judul_pola LIKE '%??%' OR contoh_jp LIKE '%??%'");
    mysqli_query($conn, "INSERT INTO materi_bunpou (user_id, level, judul_pola, rumus, penjelasan, contoh_jp, contoh_id) VALUES
        (NULL, 'N5', '1. ～は～です / ではありません (Kalimat Nomina)', 'KB 1 + は + KB 2 + です / ではありません', 'Menyatakan identitas, profesi, atau status. Bentuk negatif sopannya adalah ではありません (atau じゃありません).', 'わたしは がくせいです。にほんじんでは ありません。', 'Saya adalah pelajar. Saya bukan orang Jepang.'),
        (NULL, 'N5', '2. ～も (Partikel Juga)', 'KB + も + Predikat', 'Menggantikan partikel は, が, atau を ketika memiliki kesamaan predikat dengan pernyataan sebelumnya.', 'ミラーさんは かいしゃいんです。グプタさんも かいしゃいんです。', 'Saudara Miller adalah karyawan. Saudara Gupta juga karyawan.'),
        (NULL, 'N5', '3. ～の～ (Kepemilikan & Keterangan Isi)', 'KB 1 + の + KB 2', 'Menghubungkan dua kata benda untuk menyatakan kepemilikan, asal, bidang, atau keterangan.', 'これは コンピューターの ほんです。', 'Ini adalah buku tentang komputer.'),
        (NULL, 'N5', '4. これ / それ / あれ / どれ (Kata Tunjuk Benda)', 'これ / それ / あれ + は + KB + です', 'これ (ini, dekat pembicara), それ (itu, dekat lawan bicara), あれ (itu, jauh dari keduanya), どれ (yang mana).', 'それは わたしの かぎです。', 'Itu adalah kunci milik saya.'),
        (NULL, 'N5', '5. この / その / あの / どの + Kata Benda', 'この / その / あの + KB + は～', 'Kata tunjuk yang wajib langsung diikuti oleh Kata Benda di belakangnya.', 'あの ひとは どなたですか。', 'Orang yang di sana itu siapa?'),
        (NULL, 'N5', '6. ここ / そこ / あそこ / どこ (Kata Tunjuk Tempat)', 'ここ / そこ / あそこ + は + Tempat + です', 'Menunjukkan lokasi: ここ (di sini), そこ (di situ), あそこ (di sana). Bentuk sopannya: こちら / そちら / あちら.', 'うけつけは あそこです。', 'Meja resepsionis ada di sebelah sana.'),
        (NULL, 'N5', '7. ～時 ～分 (Menyatakan Jam & Menit)', 'Angka + じ + Angka + ふん/ぷん + です', 'Perhatikan perubahan bunyi khusus: 4時 (よじ), 7時 (しちじ), 9時 (くじ), dan 30分 (さんじゅっぷん / はん).', 'いま ごぜん くじ はん です。', 'Sekarang pukul 09.30 pagi.'),
        (NULL, 'N5', '8. ～から～まで (Rentang Waktu & Tempat)', 'Waktu/Tempat 1 + から + Waktu/Tempat 2 + まで', 'Menyatakan titik awal (dari) hingga titik akhir (sampai) untuk waktu maupun jarak tempat.', 'ぎんこうは くじから さんじまでです。', 'Bank buka dari jam 9 sampai jam 3.'),
        (NULL, 'N5', '9. ～に (Partikel Waktu Spesifik)', 'Waktu Spesifik (Jam/Hari/Tanggal) + に + KK', 'Menandai waktu terjadinya aksi. Tidak dipakai untuk kata waktu relatif seperti きょう, あした, まいにち.', 'まいあさ ろくじに おきます。', 'Setiap pagi saya bangun pada pukul 6.'),
        (NULL, 'N5', '10. ～へ / ～に いきます・きます・かえります', 'Tempat + へ (atau に) + KK Perpindahan', 'Menunjukkan arah tujuan perpindahan. Partikel へ dibaca sebagai \"e\".', 'らいしゅう きょうとへ いきます。', 'Minggu depan saya akan pergi ke Kyoto.'),
        (NULL, 'N5', '11. ～で (Transportasi & Alat)', 'Alat/Kendaraan + で + KK', 'Menandai sarana transportasi, alat kerja, atau bahasa yang digunakan. Untuk jalan kaki memakai あるいて (tanpa で).', 'でんしゃで かいしゃへ いきます。', 'Saya pergi ke kantor naik kereta.'),
        (NULL, 'N5', '12. ～と (Bersama Orang & Penghubung KB)', 'Orang + と + KK / KB 1 + と + KB 2', 'Menyatakan melakukan aktivitas bersama seseorang, atau menghubungkan dua kata benda (dan).', 'ともだちと えいがを みました。', 'Saya menonton film bersama teman.'),
        (NULL, 'N5', '13. ～を (Partikel Objek Langsung)', 'KB + を + KK Transitif', 'Menandai objek yang dikenai tindakan langsung. Partikel を dibaca \"o\".', 'パンと たまごを たべます。', 'Saya makan roti dan telur.'),
        (NULL, 'N5', '14. ～で (Tempat Terjadinya Aktivitas)', 'Tempat + で + KK Aksi', 'Menandai lokasi berlangsungnya suatu kegiatan atau peristiwa.', 'えきの まえで しんぶんを かいました。', 'Saya membeli koran di depan stasiun.'),
        (NULL, 'N5', '15. ～ませんか / ～ましょう (Ajakan)', 'KK (Bentuk Masu dicoret) + ませんか / ましょう', '～ませんか untuk mengajak secara sopan (maukah?), ～ましょう untuk mengajak/menyetujui (ayo).', 'いっしょに おちゃを のみませんか。ええ、のみましょう。', 'Maukah minum teh bersama? Ya, ayo minum.'),
        (NULL, 'N5', '16. ～に (Penerima) & ～から (Pemberi)', 'Orang + に あげます / Orang + に(から) もらいます', 'Partikel に menandai pihak penerima pada あげます, dan menandai pihak pemberi pada もらいます.', 'わたしは ははに はなを あげました。', 'Saya memberi bunga kepada ibu.'),
        (NULL, 'N5', '17. もう～ました / まだです (Sudah & Belum)', 'もう + KK (Bentuk ました) / いいえ、まだです', 'Menanyakan dan menjawab apakah suatu aktivitas sudah selesai dilakukan.', 'もう しゅくだいを しましたか。――はい、もう しました。', 'Apakah sudah mengerjakan PR? -- Ya, sudah.'),
        (NULL, 'N5', '18. Kata Sifat-i & Kata Sifat-na (Bentuk Dasar)', 'KS-i + です / KS-na + です (tanpa な)', 'KS-i selalu berakhiran huruf い (kecuali きれい, ゆうめい yang merupakan KS-na).', 'ふじさんは たかいです。ならは しずかな まちです。', 'Gunung Fuji tinggi. Nara adalah kota yang tenang.'),
        (NULL, 'N5', '19. とても / あまり～ません (Tingkat Keterangan)', 'とても + Positif / あまり + Negatif', 'とても berarti sangat (selalu kalimat positif), あまり berarti tidak begitu (selalu kalimat negatif).', 'この えいがは あまり おもしろくないです。', 'Film ini tidak begitu menarik.'),
        (NULL, 'N5', '20. ～が あります / わかります (Kepemilikan & Paham)', 'KB + が + あります / わかります', 'Kata kerja あります (punya) dan わかります (mengerti) selalu menandai objeknya dengan partikel が.', 'わたしは ひらがなが わかります。じかんが ありません。', 'Saya mengerti Hiragana. Saya tidak punya waktu.'),
        (NULL, 'N5', '21. ～が すきです / きらいです / じょうずです / へたです', 'KB + が + すき / きらい / じょうず / へた です', 'Menyatakan kesukaan atau kemahiran terhadap suatu hal menggunakan partikel が.', 'わたしは りょうりが じょうずでは ありません。', 'Saya tidak pandai memasak.'),
        (NULL, 'N5', '22. ～から (Alasan / Sebab-Akibat)', 'Kalimat Alasan + から、Kalimat Akibat', 'Menjelaskan alasan di bagian depan sebelum から, lalu diikuti akibatnya.', 'じかんが ありませんから、タクシーで いきます。', 'Karena tidak ada waktu, saya pergi naik taksi.'),
        (NULL, 'N5', '23. ～に～があります / います (Keberadaan)', 'Tempat + に + Benda/Orang + が + あります / います', 'あります untuk benda mati/tumbuhan; います untuk manusia/hewan.', 'にわに いぬが います。へやに テレビが あります。', 'Di halaman ada anjing. Di kamar ada TV.'),
        (NULL, 'N5', '24. ～や～など (Menyebutkan Sebagian Contoh)', 'KB 1 + や + KB 2 + など', 'Menyebutkan beberapa benda sebagai perwakilan dari masih banyak benda lainnya.', 'はこの なかに てがみや しゃしんなどが あります。', 'Di dalam kotak ada surat, foto, dan lain-lain.'),
        (NULL, 'N5', '25. Kata Posisi (うえ・した・まえ・うしろ・なか・そと)', 'KB 1 + の + Posisi + に + KB 2 + が あります', 'Menjelaskan letak spesifik suatu benda terhadap benda acuan.', 'つくえの したに ねこが います。', 'Di bawah meja ada kucing.'),
        (NULL, 'N5', '26. Kata Bantu Bilangan (Josuushi)', 'KB + を + Jumlah (tanpa partikel) + KK', 'Kata bilangan diletakkan langsung sebelum kata kerja tanpa partikel di antaranya.', 'りんごを よっつ かいました。', 'Saya membeli 4 buah apel.'),
        (NULL, 'N5', '27. ～てください (Permintaan Sopan)', 'KK (Bentuk Te) + ください', 'Meminta atau mempersilakan lawan bicara melakukan sesuatu secara sopan.', 'すみませんが、この かんじの よみかたを おしえて ください。', 'Permisi, tolong beri tahu cara baca Kanji ini.'),
        (NULL, 'N5', '28. ～ています (Sedang Berlangsung & Status)', 'KK (Bentuk Te) + います', 'Menyatakan aksi yang sedang terjadi sekarang, profesi, tempat tinggal, atau status menikah.', 'いま あめが ふっています。わたしは とうきょうに すんでいます。', 'Sekarang sedang turun hujan. Saya tinggal di Tokyo.'),
        (NULL, 'N5', '29. ～ましょうか (Menawarkan Bantuan)', 'KK (Bentuk Masu dicoret) + ましょうか', 'Menawarkan bantuan kepada lawan bicara secara sopan.', 'かさがないですね。かしましょうか。', 'Tidak punya payung ya. Mari saya pinjamkan?'),
        (NULL, 'N5', '30. ～てもいいですか (Meminta Izin)', 'KK (Bentuk Te) + もいいですか', 'Meminta izin untuk melakukan suatu tindakan.', 'ここに すわっても いいですか。――ええ、どうぞ。', 'Bolehkah saya duduk di sini? -- Ya, silakan.'),
        (NULL, 'N5', '31. ～てはいけません (Larangan Keras)', 'KK (Bentuk Te) + はいけません', 'Menyatakan larangan atau aturan yang tidak boleh dilanggar.', 'びじゅつかんの なかで しゃしんを とっては いけません。', 'Di dalam museum seni tidak boleh mengambil foto.'),
        (NULL, 'N5', '32. ～て、～ (Urutan Aksi Beruntun)', 'KK 1 (Bentuk Te)、KK 2 (Bentuk Te)、KK 3', 'Menggabungkan beberapa aktivitas secara berurutan dalam satu kalimat.', 'きのう デパートへ いって、かいものして、えいがを みました。', 'Kemarin saya pergi ke toserba, berbelanja, lalu menonton film.'),
        (NULL, 'N5', '33. ～てから (Setelah Melakukan... Berurutan)', 'KK 1 (Bentuk Te) + から、KK 2', 'Menekankan bahwa KK 2 dilakukan tepat setelah KK 1 selesai.', 'くにへ かえってから、ちちの かいしゃで はたらきます。', 'Setelah pulang ke negara asal, saya akan bekerja di perusahaan ayah.'),
        (NULL, 'N5', '34. Sambungan Kata Sifat & Kata Benda (～くて / ～で)', 'KS-i (dicoret い) + くて / KS-na & KB + で', 'Menghubungkan dua sifat atau keterangan dalam satu kalimat.', 'この レストランは やすくて、おいしいです。', 'Restoran ini murah dan enak.'),
        (NULL, 'N5', '35. ～ないでください (Tolong Jangan...)', 'KK (Bentuk Nai) + でください', 'Meminta lawan bicara agar tidak melakukan suatu tindakan.', 'わすれないで ください。', 'Tolong jangan lupa.'),
        (NULL, 'N5', '36. ～なければなりません (Harus Melakukan...)', 'KK (Bentuk Nai dicoret い) + ければなりません', 'Menyatakan keharusan atau kewajiban mutlak.', 'くすりを のまなければ なりません。', 'Saya harus minum obat.'),
        (NULL, 'N5', '37. ～なくてもいいです (Tidak Perlu / Tidak Harus)', 'KK (Bentuk Nai dicoret い) + くてもいいです', 'Menyatakan bahwa suatu tindakan tidak perlu dilakukan.', 'あしたは こなくても いいです。', 'Besok tidak perlu datang.'),
        (NULL, 'N5', '38. ～ことができます (Bisa / Mampu Melakukan...)', 'KK (Bentuk Kamus) + ことができます / KB + ができます', 'Menyatakan kemampuan atau kemungkinan melakukan sesuatu.', 'カードで はらう ことが できます。', 'Bisa membayar dengan kartu.'),
        (NULL, 'N5', '39. ～まえに (Sebelum Melakukan...)', 'KK (Bentuk Kamus) + まえに / KB + のまえに', 'Menyatakan urutan waktu sebelum aksi atau kejadian tertentu.', 'しょくじの まえに、てを あらいます。', 'Sebelum makan, saya mencuci tangan.'),
        (NULL, 'N5', '40. ～たことがあります (Pernah Melakukan...)', 'KK (Bentuk Ta) + ことがあります', 'Menyatakan pengalaman yang pernah dialami.', 'うまに のった ことが あります。', 'Saya pernah menunggang kuda.'),
        (NULL, 'N5', '41. ～たり～たりします (Melakukan... dan...)', 'KK (Bentuk Ta) + り、KK (Bentuk Ta) + りします', 'Menyebutkan contoh beberapa kegiatan secara tidak berurutan.', 'にちようびは テニスを したり、さんぽしたり します。', 'Hari Minggu saya bermain tenis, jalan-jalan, dan lain-lain.'),
        (NULL, 'N5', '42. ～なります / ～します (Perubahan Keadaan)', 'KS-i (～く) / KS-na & KB (～に) + なります', 'Menyatakan perubahan keadaan secara alami (なります) atau disengaja (します).', 'さむく なりましたね。おとを おおきく します。', 'Sudah menjadi dingin ya. Saya besarkan suaranya.'),
        (NULL, 'N5', '43. ～たいです / ～がほしいです (Keinginan)', 'KK (Masu dicoret) + たいです / KB + がほしいです', '～たい untuk keinginan melakukan aksi; ～がほしい untuk keinginan memiliki benda.', 'みずが のみたいです。くるまが ほしいです。', 'Saya ingin minum air. Saya ingin mobil.'),
        (NULL, 'N5', '44. ～ながら (Sambil Melakukan...)', 'KK 1 (Masu dicoret) + ながら + KK 2', 'Melakukan dua kegiatan bersamaan oleh subjek yang sama.', 'テレビを みながら、しょくじします。', 'Saya makan sambil menonton TV.'),
        (NULL, 'N5', '45. ～たほうがいいです (Saran / Anjuran)', 'KK (Bentuk Ta / Bentuk Nai) + ほうがいいです', 'Memberikan saran atau nasihat yang lebih baik dilakukan.', 'まいにち うんどうした ほうが いいです。', 'Sebaiknya berolahraga setiap hari.'),
        (NULL, 'N5', '46. ～より～のほうが / ～のなかで～がいちばん', 'KB 1 より KB 2 のほうが～ / KB のなかで KB がいちばん～', 'Perbandingan dua hal (lebih... daripada...) dan superlatif (paling...).', 'スポーツの なかで サッカーが いちばん おもしろいです。', 'Di antara olahraga, sepak bola paling menarik.'),
        (NULL, 'N5', '47. ～とおもいます / ～といいます (Pendapat & Kutipan)', 'Kalimat Bentuk Biasa + とおもいます / と いいます', 'Menyatakan dugaan/pendapat (とおもいます) atau mengutip ucapan (といいます).', 'あしたは あめが ふると おもいます。', 'Saya pikir besok akan turun hujan.'),
        (NULL, 'N5', '48. ～でしょう (Konfirmasi & Perkiraan)', 'Kalimat Bentuk Biasa (tanpa だ untuk KS-na/KB) + でしょう', 'Meminta persetujuan lawan bicara (kan?) atau menyatakan perkiraan.', 'あしたは いい てんきでしょう。', 'Besok cuacanya pasti bagus, kan?'),
        (NULL, 'N5', '49. ～とき (Ketika / Saat...)', 'KK / KS-i / KS-na (な) / KB (の) + とき', 'Menyatakan waktu atau kondisi saat suatu kejadian berlangsung.', 'ひまな とき、うちへ あそびに きて ください。', 'Ketika senggang, silakan datang bermain ke rumah.'),
        (NULL, 'N5', '50. ～と (Pengandaian Otomatis & Petunjuk Arah)', 'KK (Bentuk Kamus / Nai) + と、Hasil Otomatis', 'Menyatakan akibat yang pasti terjadi atau petunjuk arah jalan.', 'この ボタンを おすと、おつりが でます。', 'Kalau menekan tombol ini, uang kembaliannya akan keluar.')");
}

$cek_rusak_soal = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM soal_kuis WHERE pertanyaan LIKE '%??%' OR opsi_a LIKE '%??%'");
$rusak_soal = ($cek_rusak_soal && $rs = mysqli_fetch_assoc($cek_rusak_soal)) ? (int)$rs['jml'] : 0;

if ($rusak_soal > 0 || hitungBarisSistem($conn, 'soal_kuis') < 80) {
    mysqli_query($conn, "DELETE FROM soal_kuis WHERE user_id IS NULL OR pertanyaan LIKE '%??%' OR opsi_a LIKE '%??%'");
    mysqli_query($conn, "INSERT INTO soal_kuis (user_id, kategori, materi, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) VALUES
        (NULL, 'Bunpou', 'Partikel Tempat Aksi', 'きのう としょかん（ ） にほんごの ほんを かりました。', 'で', 'に', 'へ', 'を', 'A'),
        (NULL, 'Bunpou', 'Urutan Waktu (まえに)', 'まいばん ねる（ ）、はを みがきます。', 'あとで', 'まえに', 'ながら', 'から', 'B'),
        (NULL, 'Bunpou', 'Urutan Waktu (あとで)', 'ばんごはんを（ ）あとで、おふろに はいります。', 'たべる', 'たべて', 'たべた', 'たべない', 'C'),
        (NULL, 'Bunpou', 'Konjugasi Kata Sifat-i', 'この へやは あまり（ ）です。', 'ひろくない', 'ひろくなかった', 'ひろい', 'ひろかった', 'A'),
        (NULL, 'Bunpou', 'Konjugasi Kata Sifat-na', 'きのうの おまつりは とても（ ）。', 'にぎやかです', 'にぎやかでした', 'にぎやかくないです', 'にぎやかかった', 'B'),
        (NULL, 'Bunpou', 'Meminta Izin (てもいい)', 'きょうしつで しゃしんを（ ）も いいですか。', 'とる', 'とった', 'とって', 'とらない', 'C'),
        (NULL, 'Bunpou', 'Larangan (てはいけない)', 'びょういんの なかで たばこを（ ）はいけません。', 'すう', 'すって', 'すった', 'すわない', 'B'),
        (NULL, 'Bunpou', 'Permintaan Jangan (ないで)', 'ここに くるまを（ ）で ください。', 'とめる', 'とめて', 'とめた', 'とめない', 'D'),
        (NULL, 'Bunpou', 'Kemampuan (ことができる)', 'わたしは かんじを すこし（ ）ことが できます。', 'よむ', 'よんで', 'よんだ', 'よみます', 'A'),
        (NULL, 'Bunpou', 'Kegiatan (たり～たり)', 'にちようびは ほんを（ ）、おんがくを きいたり します。', 'よむり', 'よんだり', 'よんでり', 'よみたり', 'B'),
        (NULL, 'Bunpou', 'Anjuran (たほうがいい)', 'かぜを ひきましたから、きょうは はやく（ ）ほうが いいです。', 'ねる', 'ねて', 'ねた', 'ねない', 'C'),
        (NULL, 'Bunpou', 'Perbandingan (より)', 'バス（ ） でんしゃの ほうが はやいです。', 'から', 'まで', 'ほど', 'より', 'D'),
        (NULL, 'Bunpou', 'Alasan Halus (ので)', 'この まちは しずか（ ）、とても すきです。', 'ので', 'なので', 'だので', 'での', 'B'),
        (NULL, 'Bunpou', 'Partikel Keberadaan', 'つくえの うえ（ ） あたらしい しんぶんが あります。', 'で', 'を', 'に', 'へ', 'C'),
        (NULL, 'Bunpou', 'Kewajiban (なければなりません)', 'あした しけんが ありますから、きょうは べんきょう（ ）なりません。', 'しなければ', 'しないでは', 'しては', 'したら', 'A'),
        (NULL, 'Bunpou', 'Tidak Perlu (なくてもいい)', 'あしたは やすみですから、はやく（ ）いいです。', 'おきなくて', 'おきなくても', 'おきては', 'おきたくても', 'B'),
        (NULL, 'Bunpou', 'Pengalaman (たことがある)', 'わたしは ふじさんに（ ）ことが あります。', 'のぼる', 'のぼって', 'のぼった', 'のぼらない', 'C'),
        (NULL, 'Bunpou', 'Sambil (ながら)', 'いつも ラジオを（ ）、あさごはんを たべます。', 'きくながら', 'きいてながら', 'きいたながら', 'ききながら', 'D'),
        (NULL, 'Bunpou', 'Keinginan Benda (がほしい)', 'たんじょうびに あたらしい とけい（ ） ほしいです。', 'が', 'を', 'に', 'で', 'A'),
        (NULL, 'Bunpou', 'Menawarkan Bantuan (ましょうか)', 'あついですね。まどを（ ）。', 'あけませんか', 'あけましょうか', 'あけています', 'あけたいです', 'B'),
        (NULL, 'Bunpou', 'Partikel Sarana/Alat', 'まいにち じてんしゃ（ ） がっこうへ いきます。', 'に', 'を', 'で', 'へ', 'C'),
        (NULL, 'Bunpou', 'Partikel Penerima', 'わたしは はは（ ） たんじょうびの プレゼントを あげました。', 'を', 'で', 'から', 'に', 'D'),
        (NULL, 'Bunpou', 'Partikel Pemberi', 'せんせい（ ） この じしょを もらいました。', 'に', 'を', 'で', 'へ', 'A'),
        (NULL, 'Bunpou', 'Kata Tanya Jumlah Benda', 'りんごを（ ）かいましたか。――いつつ かいました。', 'いくら', 'いくつ', 'なんにん', 'なんがい', 'B'),
        (NULL, 'Bunpou', 'Kata Tanya Harga', 'この かばんは（ ）ですか。――さんぜんえんです。', 'いくつ', 'どれ', 'いくら', 'どちら', 'C'),
        (NULL, 'Bunpou', 'Partikel Batas Waktu', 'ぎんこうは くじ（ ） さんじまでです。', 'に', 'で', 'を', 'から', 'D'),
        (NULL, 'Bunpou', 'Perubahan Keadaan (なります)', 'はるに なりましたから、だんだん（ ）なりました。', 'あたたかい', 'あたたかく', 'あたたかいに', 'あたたかくて', 'B'),
        (NULL, 'Bunpou', 'Pendapat (とおもいます)', 'あしたは あめが（ ）と おもいます。', 'ふる', 'ふって', 'ふります', 'ふり', 'A'),
        (NULL, 'Bunpou', 'Pengandaian Otomatis (と)', 'この みちを まっすぐ（ ）、みぎに えきが あります。', 'いって', 'いった', 'いくと', 'いったら', 'C'),
        (NULL, 'Bunpou', 'Ketika / Saat (とき)', 'こども（ ） とき、よく かわで およぎました。', 'の', 'な', 'だ', 'に', 'A'),
        (NULL, 'Bunpou', 'Sambungan Kata Sifat-i', 'この りょうりは（ ）、とても おいしいです。', 'やすいで', 'やすくて', 'やすいくて', 'やすかった', 'B'),
        (NULL, 'Bunpou', 'Urutan Beruntun (てから)', 'ばんごはんを（ ）、テレビを みます。', 'たべてから', 'たべたから', 'たべるから', 'たべながら', 'A'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'きのう ＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ いきました。<br>1. ともだち 2. えき 3. と 4. へ', '1. ともだち', '2. えき', '3. と', '4. へ', 'B'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'わたしは ＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ すきです。<br>1. のなかで 2. いちばん 3. くだもの 4. りんごが', '1. のなかで', '2. いちばん', '3. くだもの', '4. りんごが', 'D'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'としょかんで ＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ いけません。<br>1. はなして 2. おおきい 3. は 4. こえで', '1. はなして', '2. おおきい', '3. は', '4. こえで', 'A'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'にちようびは ＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ します。<br>1. べんきょう 2. たり 3. したり 4. そうじし', '1. べんきょう', '2. たり', '3. したり', '4. そうじし', 'D'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'すみませんが、＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ ください。<br>1. おしえて 2. の 3. を 4. じゅうしょ', '1. おしえて', '2. の', '3. を', '4. じゅうしょ', 'C'),
        (NULL, 'Bunpou', 'Soal Bintang JLPT N5 (★)', 'らいねん ＿＿＿ ＿＿＿ ＿★＿ ＿＿＿ おもいます。<br>1. へ 2. と 3. にほん 4. いきたい', '1. へ', '2. と', '3. にほん', '4. いきたい', 'D'),
        (NULL, 'Bunpou', 'Wacana JLPT N5 (Bunshou)', 'きのう わたしは デパートへ いきました。そこで ははの たんじょうびの プレゼントを（ ）。とても うれしかったです。', 'かいます', 'かいました', 'かいません', 'かってください', 'B'),
        (NULL, 'Bunpou', 'Wacana JLPT N5 (Bunshou)', 'まいあさ わたしは しちじに おきます。あさごはんを たべてから、がっこうへ いきます。（ ） じゅうにじから しょくどうで ひるごはんを たべます。', 'それから', 'しかし', 'では', 'あまり', 'A'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Tempat)', '「図書館」の よみかたは どれですか。', 'としょかん', 'どうぶつえん', 'びじゅつかん', 'たいいくかん', 'A'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Kendaraan)', '「自転車」の よみかたは どれですか。', 'じどうしゃ', 'でんしゃ', 'じてんしゃ', 'ちかてつ', 'C'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Fasilitas)', '「病院」の よみかたは どれですか。', 'びよういん', 'びょういん', 'ゆうびんきょく', 'ぎんこう', 'B'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Benda)', '「新聞」の よみかたは どれですか。', 'しんぶん', 'ざっし', 'てがみ', 'きって', 'A'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Transportasi)', '「飛行機」の よみかたは どれですか。', 'ふね', 'しんかんせん', 'ひこうき', 'タクシー', 'C'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Waktu)', '「来週」の よみかたは どれですか。', 'せんしゅう', 'こんしゅう', 'まいしゅう', 'らいしゅう', 'D'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Arah)', '「東口」の よみかたは どれですか。', 'にしぐち', 'ひがしぐち', 'みなみぐち', 'きたぐち', 'B'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Uang)', '「一万円」の よみかたは どれですか。', 'いちまんえん', 'せんえん', 'ひゃくえん', 'じゅうまんえん', 'A'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Hari)', '「水曜日」の よみかたは どれですか。', 'もくようび', 'かようび', 'すいようび', 'きんようび', 'C'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Cuaca)', '「天気」の よみかたは どれですか。', 'げんき', 'でんき', 'びょうき', 'てんき', 'D'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Tanggal)', '「二十日」の よみかたは どれですか。', 'にじゅうにち', 'はつか', 'ついたち', 'とおか', 'B'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Orang)', '「一人」の よみかたは どれですか。', 'いちにん', 'ひとり', 'ふたり', 'さんにん', 'B'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Waktu Pagi)', '「午前」の よみかたは どれですか。', 'ごご', 'ごぜん', 'しょうご', 'よなか', 'B'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Negara)', '「外国」の よみかたは どれですか。', 'がいこく', 'ちゅうごく', 'かんこく', 'にほん', 'A'),
        (NULL, 'Kotoba', 'Bacaan Kanji (Kantor Pos)', '「郵便局」の よみかたは どれですか。', 'ぎんこう', 'ゆうびんきょく', 'としょかん', 'たいしかん', 'B'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Kata Sifat)', 'この くつは とても「あたらしい」です。', '古い', '安い', '高い', '新しい', 'D'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Orang)', 'あした「ともだち」と えいがを みます。', '家族', '友達', '先生', '兄弟', 'B'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Benda)', 'へやが くらくなりましたから、「でんき」を つけます。', '天気', '元気', '電気', '病気', 'C'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Kata Kerja)', 'スーパーで くだものと やさいを「かいます」。', '買います', '書きます', '聞きます', '貸します', 'A'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Aktivitas)', 'まいあさ あさごはんを たべながら ほんを「よみます」。', '飲みます', '休みます', '住みます', '読みます', 'D'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Keluarga)', 'わたしの「ちち」は かいしゃいんです。', '母', '父', '兄', '弟', 'B'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Sekolah)', 'まいにち はちじに「がっこう」へ いきます。', '学校', '学生', '大学', '先生', 'A'),
        (NULL, 'Kotoba', 'Penulisan Katakana (Benda)', 'つくえの うえに「ノート」が あります。', 'ペン', 'カメラ', 'ノート', 'テーブル', 'C'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Minuman)', 'つめたい「みず」を のみたいです。', '火', '木', '水', '金', 'C'),
        (NULL, 'Kotoba', 'Penulisan Kanji (Gunung)', 'にほんの「やま」で ふじさんが いちばん たかいです。', '川', '田', '山', '空', 'C'),
        (NULL, 'Kotoba', 'Konteks Kalimat (Meminjam)', 'わたしは としょかんで にほんごの ほんを（ ）。', 'かしました', 'かりました', 'とめました', 'わすれました', 'B'),
        (NULL, 'Kotoba', 'Konteks Kalimat (Sekolah)', 'いえへ かえってから、まいにち がっこうの（ ）を します。', 'りゅうがく', 'しゅくだい', 'てんき', 'きっぷ', 'B'),
        (NULL, 'Kotoba', 'Konteks Kata Sifat (Situasi)', 'ここは くるまが おおいですから、とても（ ）です。', 'あぶない', 'かんたん', 'しずか', 'ひろい', 'A'),
        (NULL, 'Kotoba', 'Konteks Kata Sifat (Suasana)', 'としょかんの なかは とても（ ）です。', 'にぎやか', 'あぶない', 'しずか', 'せまい', 'C'),
        (NULL, 'Kotoba', 'Konteks Kata Kerja (Kejadian)', 'きょうしつに かさを（ ）しまいました。', 'とって', 'わすれて', 'およいで', 'かって', 'B'),
        (NULL, 'Kotoba', 'Konteks Kata Kerja (Cuaca)', 'あめが（ ）いますから、かさを もって いきます。', 'ふって', 'ふいて', 'とんで', 'はれて', 'A'),
        (NULL, 'Kotoba', 'Konteks Kata Kerja (Pakaian)', 'さむいですから、あつい コートを（ ）。', 'はきます', 'かぶります', 'きます', 'かけます', 'C'),
        (NULL, 'Kotoba', 'Konteks Kata Benda (Peralatan)', 'おなかが すきましたから、（ ）で ラーメンを たべます。', 'はし', 'かぎ', 'さら', 'はこ', 'A'),
        (NULL, 'Kotoba', 'Konteks Kata Keterangan', 'わたしは にほんごが（ ）わかりません。', 'とても', 'よく', 'ぜんぜん', 'いつも', 'C'),
        (NULL, 'Kotoba', 'Konteks Transportasi', 'しんじゅくえきで ちかてつに（ ）。', 'のりかえます', 'あびます', 'ならいます', 'みがきます', 'A'),
        (NULL, 'Kotoba', 'Sinonim JLPT N5 (Ruigi)', '「この もんだいは むずかしくないです。」と おなじ いみの ぶんは どれですか。', 'この もんだいは たいへんです。', 'この もんだいは かんたんです。', 'この もんだいは つまらないです。', 'この もんだいは ながいです。', 'B'),
        (NULL, 'Kotoba', 'Sinonim JLPT N5 (Ruigi)', '「きのう あにが けっこんしました。」と おなじ いみの ぶんは どれですか。', 'きのう おにいさんが けっこんしました。', 'きのう おとうとが けっこんしました。', 'きのう あねが けっこんしました。', 'きのう おじさんが けっこんしました。', 'A'),
        (NULL, 'Kotoba', 'Sinonim JLPT N5 (Ruigi)', '「わたしは いつも ひるごはんの あとで コーヒーを のみます。」', 'ひるごはんを たべる まえに コーヒーを のみます。', 'ひるごはんを たべながら コーヒーを のみます。', 'ひるごはんを たべてから コーヒーを のみます。', 'ひるごはんを たべないで コーヒーを のみます。', 'C'),
        (NULL, 'Kotoba', 'Sinonim JLPT N5 (Ruigi)', '「この えいがは おもしろくなかったです。」と おなじ いみの ぶんは どれですか。', 'この えいがは たのしかったです。', 'この えいがは つまらなかったです。', 'この えいがは みじかかったです。', 'この えいがは むずかしかったです。', 'B'),
        (NULL, 'Kotoba', 'Sinonim JLPT N5 (Ruigi)', '「らいしゅうの どようびは しごとが ありません。」と おなじ いみの ぶんは どれですか。', 'らいしゅうの どようびは いそがしいです。', 'らいしゅうの どようびは たいせつです。', 'らいしゅうの どようびは ゆうめいです。', 'らいしゅうの どようびは ひまです。', 'D')");
}
$cek_foto = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'foto'");
if ($cek_foto && mysqli_num_rows($cek_foto) === 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN foto VARCHAR(255) NULL DEFAULT NULL AFTER role");
}

$upload_dir = dirname(__DIR__) . '/uploads/profil';
if (!is_dir($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

if (isset($_SESSION['user_id'])) {
    $uid_sess = (int)$_SESSION['user_id'];
    $res_foto_sess = mysqli_query($conn, "SELECT nama, foto FROM users WHERE id = $uid_sess LIMIT 1");
    if ($res_foto_sess && $row_fs = mysqli_fetch_assoc($res_foto_sess)) {
        $_SESSION['nama'] = $row_fs['nama'];
        $_SESSION['foto'] = $row_fs['foto'];
    }
}

function tampilAvatar($foto, $nama, $prefix = '', $kelas = 'avatar-sm') {
    $inisial = strtoupper(mb_substr(trim($nama), 0, 1, 'UTF-8'));
    if ($inisial === '') {
        $inisial = 'U';
    }
    if (!empty($foto)) {
        $path_fisik = dirname(__DIR__) . '/uploads/profil/' . $foto;
        if (file_exists($path_fisik)) {
            $src = htmlspecialchars($prefix . 'uploads/profil/' . $foto);
            $alt = htmlspecialchars($nama);
            return '<img src="' . $src . '" alt="' . $alt . '" class="' . $kelas . '">';
        }
    }
    return '<span class="' . $kelas . ' avatar-initial">' . htmlspecialchars($inisial) . '</span>';
}
?>