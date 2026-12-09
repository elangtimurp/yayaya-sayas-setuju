<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);

$kanji_n5 = [
    ['一', 'イチ・イツ', 'ひと(つ)', 'Satu', '一人 (ひとり) = 1 orang'],
    ['二', 'ニ', 'ふた(つ)', 'Dua', '二月 (にがつ) = Februari'],
    ['三', 'サン', 'みっ(つ)', 'Tiga', '三日 (みっか) = Tanggal 3'],
    ['四', 'シ', 'よん・よっ(つ)', 'Empat', '四時 (よじ) = Jam 4'],
    ['五', 'ゴ', 'いつ(つ)', 'Lima', '五円 (ごえん) = 5 Yen'],
    ['六', 'ロク', 'むっ(つ)', 'Enam', '六百 (ろっぴゃく) = 600'],
    ['七', 'シチ', 'なな(つ)', 'Tujuh', '七月 (しちがつ) = Juli'],
    ['八', 'ハチ', 'やっ(つ)', 'Delapan', '八百 (はっぴゃく) = 800'],
    ['九', 'キュウ・ク', 'ここの(つ)', 'Sembilan', '九時 (くじ) = Jam 9'],
    ['十', 'ジュウ', 'とお', 'Sepuluh', '十分 (じゅっぷん) = 10 menit'],
    ['百', 'ヒャク', '-', 'Ratus', '三百 (さんびゃく) = 300'],
    ['千', 'セン', 'ち', 'Ribu', '三千 (さんぜん) = 3.000'],
    ['万', 'マン・バン', '-', 'Puluh ribu', '一万円 (いちまんえん) = 10.000 Yen'],
    ['円', 'エン', 'まる(い)', 'Yen / Bulat', '百円 (ひゃくえん) = 100 Yen'],
    ['日', 'ニチ・ジツ', 'ひ・か', 'Hari / Matahari', '日曜日 (にちようび) = Hari Minggu'],
    ['月', 'ゲツ・ガツ', 'つき', 'Bulan', '月曜日 (げつようび) = Hari Senin'],
    ['火', 'カ', 'ひ', 'Api', '火曜日 (かようび) = Hari Selasa'],
    ['水', 'スイ', 'みず', 'Air', '水曜日 (すいようび) = Hari Rabu'],
    ['木', 'モク・ボク', 'き', 'Pohon / Kayu', '木曜日 (もくようび) = Hari Kamis'],
    ['金', 'キン・コン', 'かね', 'Emas / Uang', '金曜日 (きんようび) = Hari Jumat'],
    ['土', 'ド・ト', 'つち', 'Tanah', '土曜日 (どようび) = Hari Sabtu'],
    ['年', 'ネン', 'とし', 'Tahun', '来年 (らいねん) = Tahun depan'],
    ['今', 'コン・キン', 'いま', 'Sekarang', '今日 (きょう) = Hari ini'],
    ['週', 'シュウ', '-', 'Minggu (pekan)', '来週 (らいしゅう) = Minggu depan'],
    ['時', 'ジ', 'とき', 'Jam / Waktu', '時間 (じかん) = Waktu'],
    ['分', 'フン・ブン', 'わ(かる)', 'Menit / Mengerti', '五分 (ごふん) = 5 menit'],
    ['半', 'ハン', 'なか(ば)', 'Setengah', '一時半 (いちじはん) = Jam 1.30'],
    ['毎', 'マイ', '-', 'Setiap', '毎日 (まいにち) = Setiap hari'],
    ['先', 'セン', 'さき', 'Sebelumnya / Duluan', '先生 (せんせい) = Guru'],
    ['来', 'ライ', 'く(る)', 'Datang / Berikutnya', '来月 (らいげつ) = Bulan depan'],
    ['午', 'ゴ', '-', 'Tengah hari', '午前 (ごぜん) / 午後 (ごご)'],
    ['前', 'ゼン', 'まえ', 'Depan / Sebelum', '名前 (なまえ) = Nama'],
    ['後', 'ゴ・コウ', 'うし(ろ)・あと', 'Belakang / Setelah', '後ろ (うしろ) = Belakang'],
    ['人', 'ジン・ニン', 'ひと', 'Orang', '日本人 (にほんじん) = Orang Jepang'],
    ['男', 'ダン・ナン', 'おとこ', 'Laki-laki', '男の子 (おとこのこ) = Anak laki-laki'],
    ['女', 'ジョ・ニョ', 'おんな', 'Perempuan', '女の子 (おんなのこ) = Anak perempuan'],
    ['子', 'シ・ス', 'こ', 'Anak', '子供 (こども) = Anak-anak'],
    ['父', 'フ', 'ちち', 'Ayah', 'お父さん (おとうさん) = Ayah'],
    ['母', 'ボ', 'はは', 'Ibu', 'お母さん (おかあさん) = Ibu'],
    ['兄', 'ケイ・キョウ', 'あに', 'Kakak laki-laki', 'お兄さん (おにいさん) = Kakak laki-laki'],
    ['姉', 'シ', 'あね', 'Kakak perempuan', 'お姉さん (おねえさん) = Kakak perempuan'],
    ['弟', 'テイ・ダイ', 'おとうと', 'Adik laki-laki', '兄弟 (きょうだい) = Saudara kandung'],
    ['妹', 'マイ', 'いもうと', 'Adik perempuan', '姉妹 (しまい) = Saudara perempuan'],
    ['友', 'ユウ', 'とも', 'Teman', '友達 (ともだち) = Teman'],
    ['生', 'セイ・ショウ', 'い(きる)・う(まれる)', 'Hidup / Lahir', '学生 (がくせい) = Pelajar'],
    ['学', 'ガク', 'まな(ぶ)', 'Belajar', '大学 (だいがく) = Universitas'],
    ['校', 'コウ', '-', 'Sekolah', '学校 (がっこう) = Sekolah'],
    ['名', 'メイ・ミョウ', 'な', 'Nama', '有名 (ゆうめい) = Terkenal'],
    ['語', 'ゴ', 'かた(る)', 'Bahasa / Kata', '日本語 (にほんご) = Bahasa Jepang'],
    ['本', 'ホン', 'もと', 'Buku / Asal', '日本 (にほん) = Jepang'],
    ['国', 'コク', 'くに', 'Negara', '外国 (がいこく) = Luar negeri'],
    ['何', 'カ', 'なに・なん', 'Apa / Berapa', '何時 (なんじ) = Jam berapa'],
    ['上', 'ジョウ', 'うえ・あ(げる)', 'Atas', '机の上 (つくえのうえ) = Atas meja'],
    ['下', 'カ・ゲ', 'した・さ(げる)', 'Bawah', '地下鉄 (ちかてつ) = Kereta bawah tanah'],
    ['中', 'チュウ', 'なか', 'Dalam / Tengah', '一日中 (いちにちじゅう) = Seharian'],
    ['外', 'ガイ・ゲ', 'そと・ほか', 'Luar', '外国人 (がいこくじん) = Orang asing'],
    ['右', 'ウ・ユウ', 'みぎ', 'Kanan', '右手 (みぎて) = Tangan kanan'],
    ['左', 'サ', 'ひだり', 'Kiri', '左側 (ひだりがわ) = Sebelah kiri'],
    ['北', 'ホク', 'きた', 'Utara', '北口 (きたぐち) = Pintu keluar utara'],
    ['南', 'ナン', 'みなみ', 'Selatan', '南口 (みなみぐち) = Pintu keluar selatan'],
    ['東', 'トウ', 'ひがし', 'Timur', '東京 (とうきょう) = Tokyo'],
    ['西', 'セイ・サイ', 'にし', 'Barat', '西口 (にしぐち) = Pintu keluar barat'],
    ['山', 'サン', 'やま', 'Gunung', '富士山 (ふじさん) = Gunung Fuji'],
    ['川', 'セン', 'かわ', 'Sungai', '川口 (かわぐち) = Muara sungai'],
    ['田', 'デン', 'た', 'Sawah', '田中さん (たなかさん) = Tuan Tanaka'],
    ['木', 'モク・ボク', 'き', 'Pohon', '木々 (きぎ) = Pepohonan'],
    ['林', 'リン', 'はやし', 'Hutan kecil / Rimbun', '林さん (はやしさん) = Tuan Hayashi'],
    ['森', 'シン', 'もり', 'Hutan lebat', '森林 (しんりん) = Hutan rimba'],
    ['花', 'カ', 'はな', 'Bunga', '花火 (はなび) = Kembang api'],
    ['空', 'クウ', 'そら・あ(く)', 'Langit / Kosong', '空港 (くうこう) = Bandara'],
    ['海', 'カイ', 'うみ', 'Laut', '海外 (かいがい) = Luar negeri'],
    ['天', 'テン', 'あめ・あま', 'Langit / Surga', '天気 (てんき) = Cuaca'],
    ['気', 'キ・ケ', '-', 'Semangat / Udara', '元気 (げんき) = Sehat'],
    ['雨', 'ウ', 'あめ', 'Hujan', '大雨 (おおあめ) = Hujan lebat'],
    ['雪', 'セツ', 'ゆき', 'Salju', '大雪 (おおゆき) = Salju lebat'],
    ['電', 'デン', '-', 'Listrik', '電車 (でんしゃ) = Kereta listrik'],
    ['車', 'シャ', 'くるま', 'Mobil / Kendaraan', '自転車 (じてんしゃ) = Sepeda'],
    ['道', 'ドウ', 'みち', 'Jalan', '歩道 (ほどう) = Trotoar'],
    ['駅', 'エキ', '-', 'Stasiun', '駅前 (えきまえ) = Depan stasiun'],
    ['社', 'シャ', 'やしろ', 'Perusahaan / Kuil', '会社 (かいしゃ) = Perusahaan'],
    ['店', 'テン', 'みせ', 'Toko', '店員 (てんいん) = Pelayan toko'],
    ['銀', 'ギン', '-', 'Perak / Bank', '銀行 (ぎんこう) = Bank'],
    ['病', 'ビョウ', 'やまい', 'Sakit', '病気 (びょうき) = Penyakit'],
    ['院', 'イン', '-', 'Institusi / Gedung', '病院 (びょういん) = Rumah sakit'],
    ['行', 'コウ・ギョウ', 'い(く)', 'Pergi', '旅行 (りょこう) = Wisata'],
    ['来', 'ライ', 'く(る)', 'Datang', '来年 (らいねん) = Tahun depan'],
    ['帰', 'キ', 'かえ(る)', 'Pulang', '帰国 (きこく) = Pulang ke negara asal'],
    ['出', 'シュツ', 'で(る)・だ(す)', 'Keluar', '出口 (でぐち) = Pintu keluar'],
    ['入', 'ニュウ', 'はい(る)・い(れる)', 'Masuk', '入口 (いりぐち) = Pintu masuk'],
    ['立', 'リツ', 'た(つ)', 'Berdiri', '国立 (こくりつ) = Negeri / Nasional'],
    ['休', 'キュウ', 'やす(む)', 'Istirahat / Libur', '休み (やすみ) = Libur'],
    ['食', 'ショク', 'た(べる)', 'Makan', '食べ物 (たべもの) = Makanan'],
    ['飲', 'イン', 'の(む)', 'Minum', '飲み物 (のみもの) = Minuman'],
    ['見', 'ケン', 'み(る)', 'Melihat', '見学 (けんがく) = Kunjungan studi'],
    ['聞', 'ブン・モン', 'き(く)', 'Mendengar', '新聞 (しんぶん) = Koran'],
    ['読', 'ドク', 'よ(む)', 'Membaca', '読書 (どくしょ) = Membaca buku'],
    ['書', 'ショ', 'か(く)', 'Menulis', '図書館 (としょかん) = Perpustakaan'],
    ['話', 'ワ', 'はな(す)・はなし', 'Berbicara / Cerita', '電話 (でんわ) = Telepon'],
    ['言', 'ゲン・ゴン', 'い(う)', 'Berkata / Kata', '言葉 (ことば) = Kosakata / Bahasa'],
    ['買', 'バイ', 'か(う)', 'Membeli', '買い物 (かいもの) = Belanja'],
    ['魚', 'ギョ', 'さかな', 'Ikan', '金魚 (きんぎょ) = Ikan mas'],
    ['肉', 'ニク', '-', 'Daging', '牛肉 (ぎゅうにく) = Daging sapi'],
    ['大', 'ダイ・タイ', 'おお(きい)', 'Besar', '大きい (おおきい) = Besar'],
    ['小', 'ショウ', 'ちい(さい)', 'Kecil', '小学校 (しょうがっこう) = SD'],
    ['高', 'コウ', 'たか(い)', 'Tinggi / Mahal', '高校 (こうこう) = SMA'],
    ['安', 'アン', 'やす(い)', 'Murah / Aman', '安心 (あんしん) = Lega / Tenang'],
    ['新', 'シン', 'あたら(しい)', 'Baru', '新しい (あたらしい) = Baru'],
    ['古', 'コ', 'ふる(い)', 'Tua / Lama', '古い (ふるい) = Lama / Usang'],
    ['多', 'タ', 'おお(い)', 'Banyak', '多分 (たぶん) = Mungkin'],
    ['少', 'ショウ', 'すく(ない)・すこ(し)', 'Sedikit', '少年 (しょうねん) = Remaja laki-laki'],
    ['長', 'チョウ', 'なが(い)', 'Panjang / Kepala', '社長 (しゃちょう) = Direktur perusahaan'],
    ['白', 'ハク', 'しろ(い)', 'Putih', '白紙 (はくし) = Kertas kosong'],
    ['黒', 'コク', 'くろ(い)', 'Hitam', '黒板 (こくばん) = Papan tulis hitam'],
    ['赤', 'セキ', 'あか(い)', 'Merah', '赤ちゃん (あかちゃん) = Bayi'],
    ['青', 'セイ', 'あお(い)', 'Biru', '青年 (せいねん) = Pemuda']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanji, Konjugasi & Bilangan JLPT N5 - Japan Sekai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="kana.php">Kana</a></li>
            <li><a href="kanji.php" class="active">Kanji N5</a></li>
            <li><a href="kotoba.php">Kotoba</a></li>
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
        <h1>Kurikulum Kanji, Konjugasi & Bilangan JLPT N5</h1>
        <span class="badge badge-info">Silabus Lengkap N5</span>
    </div>

    <div class="card">
        <h2 style="font-size: 17px; color: #162b49; margin-bottom: 12px;">1. Tabel Konjugasi Kata Kerja (Golongan 1, 2, dan 3)</h2>
        <table>
            <thead>
                <tr>
                    <th>Golongan</th>
                    <th>Bentuk Masu</th>
                    <th>Bentuk Kamus</th>
                    <th>Bentuk Te</th>
                    <th>Bentuk Ta</th>
                    <th>Bentuk Nai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge badge-info">Gol. 1 (う・つ・る)</span></td>
                    <td class="jp-text">かいます (Membeli)</td>
                    <td class="jp-text">かう</td>
                    <td class="jp-text">かって</td>
                    <td class="jp-text">かった</td>
                    <td class="jp-text">かわない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-info">Gol. 1 (む・ぶ・ぬ)</span></td>
                    <td class="jp-text">のみます (Minum)</td>
                    <td class="jp-text">のむ</td>
                    <td class="jp-text">のんで</td>
                    <td class="jp-text">のんだ</td>
                    <td class="jp-text">のまない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-info">Gol. 1 (く)</span></td>
                    <td class="jp-text">かきます (Menulis)</td>
                    <td class="jp-text">かく</td>
                    <td class="jp-text">かいて</td>
                    <td class="jp-text">かいた</td>
                    <td class="jp-text">かかない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-info">Gol. 1 (ぐ)</span></td>
                    <td class="jp-text">およぎます (Berenang)</td>
                    <td class="jp-text">およぐ</td>
                    <td class="jp-text">およいで</td>
                    <td class="jp-text">およいだ</td>
                    <td class="jp-text">およがない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-info">Gol. 1 (す)</span></td>
                    <td class="jp-text">はなします (Berbicara)</td>
                    <td class="jp-text">はなす</td>
                    <td class="jp-text">はなして</td>
                    <td class="jp-text">はなした</td>
                    <td class="jp-text">はなさない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-warning">Pengecualian Gol. 1</span></td>
                    <td class="jp-text">いきます (Pergi)</td>
                    <td class="jp-text">いく</td>
                    <td class="jp-text">いって</td>
                    <td class="jp-text">いった</td>
                    <td class="jp-text">いかない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-success">Golongan 2 (Ichidan)</span></td>
                    <td class="jp-text">たべます (Makan)</td>
                    <td class="jp-text">たべる</td>
                    <td class="jp-text">たべて</td>
                    <td class="jp-text">たべた</td>
                    <td class="jp-text">たべない</td>
                </tr>
                <tr>
                    <td><span class="badge badge-danger">Golongan 3 (Irregular)</span></td>
                    <td class="jp-text">します / きます</td>
                    <td class="jp-text">する / くる</td>
                    <td class="jp-text">して / きて</td>
                    <td class="jp-text">した / きた</td>
                    <td class="jp-text">しない / こない</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="font-size: 17px; color: #162b49; margin-bottom: 12px;">2. Tabel Konjugasi Kata Sifat-i & Kata Sifat-na</h2>
        <table>
            <thead>
                <tr>
                    <th>Jenis Kata Sifat</th>
                    <th>Positif Kini</th>
                    <th>Negatif Kini</th>
                    <th>Positif Lampau</th>
                    <th>Negatif Lampau</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge badge-info">Kata Sifat-i</span></td>
                    <td class="jp-text">ひろいです (Luas)</td>
                    <td class="jp-text">ひろくないです</td>
                    <td class="jp-text">ひろかったです</td>
                    <td class="jp-text">ひろくなかったです</td>
                </tr>
                <tr>
                    <td><span class="badge badge-warning">Pengecualian いい</span></td>
                    <td class="jp-text">いいです (Bagus)</td>
                    <td class="jp-text">よくないです</td>
                    <td class="jp-text">よかったです</td>
                    <td class="jp-text">よくなかったです</td>
                </tr>
                <tr>
                    <td><span class="badge badge-success">Kata Sifat-na</span></td>
                    <td class="jp-text">しずかです (Tenang)</td>
                    <td class="jp-text">しずかではありません</td>
                    <td class="jp-text">しずかでした</td>
                    <td class="jp-text">しずかではありませんでした</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="font-size: 17px; color: #162b49; margin-bottom: 12px;">3. Tabel Waktu, Tanggal Khusus & Kata Bantu Bilangan (Josuushi)</h2>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Bacaan Khusus Wajib Dihafal (JLPT N5)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Jam (～時)</strong></td>
                    <td class="jp-text">1時 (いちじ), <strong>4時 (よじ)</strong>, <strong>7時 (しちじ)</strong>, <strong>9時 (くじ)</strong>, 何時 (なんじ)</td>
                </tr>
                <tr>
                    <td><strong>Menit (～分)</strong></td>
                    <td class="jp-text">1分 (いっぷん), 2分 (にふん), 3分 (さんぷん), 4分 (よんぷん), 5分 (ごふん), 6分 (ろっぷん), 8分 (はっぷん), 10分 (じゅっぷん), 30分 (さんじゅっぷん / はん)</td>
                </tr>
                <tr>
                    <td><strong>Tanggal (1–10, 14, 20, 24)</strong></td>
                    <td class="jp-text">1日 (ついたち), 2日 (ふつか), 3日 (みっか), 4日 (よっか), 5日 (いつか), 6日 (むいか), 7日 (なのか), 8日 (ようか), 9日 (ここのか), 10日 (とおか), 14日 (じゅうよっか), <strong>20日 (はつか)</strong>, 24日 (にじゅうよっか)</td>
                </tr>
                <tr>
                    <td><strong>Bulan (～月)</strong></td>
                    <td class="jp-text">1月 (いちがつ), <strong>4月 (しがつ)</strong>, <strong>7月 (しちがつ)</strong>, <strong>9月 (くがつ)</strong>, 何月 (なんがつ)</td>
                </tr>
                <tr>
                    <td><strong>Benda Umum (～つ)</strong></td>
                    <td class="jp-text">ひとつ (1), ふたつ (2), みっつ (3), よっつ (4), いつつ (5), むっつ (6), ななつ (7), やっつ (8), ここのつ (9), とお (10), いくつ (berapa)</td>
                </tr>
                <tr>
                    <td><strong>Orang (～人)</strong></td>
                    <td class="jp-text"><strong>一人 (ひとり)</strong>, <strong>二人 (ふたり)</strong>, 三人 (さんにん), <strong>四人 (よにん)</strong>, 何人 (なんにん)</td>
                </tr>
                <tr>
                    <td><strong>Benda Panjang (～本)</strong></td>
                    <td class="jp-text">1本 (いっぽん), 2本 (にほん), 3本 (さんぼん), 6本 (ろっぽん), 8本 (はっぽん), 10本 (じゅっぽん), 何本 (なんぼん)</td>
                </tr>
                <tr>
                    <td><strong>Benda Tipis / Mesin / Buku</strong></td>
                    <td class="jp-text">～枚 (まい: kertas/baju), ～台 (だい: mobil/komputer), ～冊 (さつ: buku), ～匹 (ひき/ぴき/びき: hewan kecil), ～階 (かい/がい: lantai gedung)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="page-header">
            <h2 style="font-size: 17px; color: #162b49;">4. Daftar Lengkap Kanji Wajib JLPT N5</h2>
            <input type="text" id="cari-kanji" onkeyup="filterKanji()" placeholder="Cari kanji, onyomi, kunyomi, arti..." style="padding: 8px 12px; border: 1px solid #cbd3e0; border-radius: 6px; font-size: 14px; min-width: 260px;">
        </div>

        <table id="tabel-kanji">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kanji</th>
                    <th>Onyomi (Bunyi China)</th>
                    <th>Kunyomi (Bunyi Jepang)</th>
                    <th>Arti</th>
                    <th>Contoh Kosakata N5</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kanji_n5 as $k): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td class="jp-text" style="font-size: 22px; font-weight: bold; color: #162b49;"><?php echo $k[0]; ?></td>
                        <td class="jp-text"><?php echo $k[1]; ?></td>
                        <td class="jp-text"><?php echo $k[2]; ?></td>
                        <td><strong><?php echo $k[3]; ?></strong></td>
                        <td class="jp-text"><?php echo $k[4]; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
function filterKanji() {
    var input = document.getElementById("cari-kanji").value.toLowerCase();
    var rows = document.querySelectorAll("#tabel-kanji tbody tr");
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(input) > -1 ? "" : "none";
    });
}
</script>

</body>
</html>