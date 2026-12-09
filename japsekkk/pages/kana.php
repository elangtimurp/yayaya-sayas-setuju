<?php
include '../config/koneksi.php';

$is_logged_in = isset($_SESSION['user_id']);
$jenis = (isset($_GET['jenis']) && $_GET['jenis'] === 'katakana') ? 'katakana' : 'hiragana';

$hiragana_dasar = [
    ['あ', 'a'], ['い', 'i'], ['う', 'u'], ['え', 'e'], ['お', 'o'],
    ['か', 'ka'], ['き', 'ki'], ['く', 'ku'], ['け', 'ke'], ['こ', 'ko'],
    ['さ', 'sa'], ['し', 'shi'], ['す', 'su'], ['せ', 'se'], ['そ', 'so'],
    ['た', 'ta'], ['ち', 'chi'], ['つ', 'tsu'], ['て', 'te'], ['と', 'to'],
    ['な', 'na'], ['に', 'ni'], ['ぬ', 'nu'], ['ね', 'ne'], ['の', 'no'],
    ['は', 'ha'], ['ひ', 'hi'], ['ふ', 'fu'], ['へ', 'he'], ['ほ', 'ho'],
    ['ま', 'ma'], ['み', 'mi'], ['む', 'mu'], ['め', 'me'], ['も', 'mo'],
    ['や', 'ya'], ['', ''], ['ゆ', 'yu'], ['', ''], ['よ', 'yo'],
    ['ら', 'ra'], ['り', 'ri'], ['る', 'ru'], ['れ', 're'], ['ろ', 'ro'],
    ['わ', 'wa'], ['', ''], ['を', 'wo'], ['', ''], ['ん', 'n']
];

$hiragana_dakuten = [
    ['が', 'ga'], ['ぎ', 'gi'], ['ぐ', 'gu'], ['げ', 'ge'], ['ご', 'go'],
    ['ざ', 'za'], ['じ', 'ji'], ['ず', 'zu'], ['ぜ', 'ze'], ['ぞ', 'zo'],
    ['だ', 'da'], ['ぢ', 'ji'], ['づ', 'zu'], ['で', 'de'], ['ど', 'do'],
    ['ば', 'ba'], ['び', 'bi'], ['ぶ', 'bu'], ['べ', 'be'], ['ぼ', 'bo'],
    ['ぱ', 'pa'], ['ぴ', 'pi'], ['ぷ', 'pu'], ['ぺ', 'pe'], ['ぽ', 'po']
];

$hiragana_yoon = [
    ['きゃ', 'kya'], ['きゅ', 'kyu'], ['きょ', 'kyo'],
    ['しゃ', 'sha'], ['しゅ', 'shu'], ['しょ', 'sho'],
    ['ちゃ', 'cha'], ['ちゅ', 'chu'], ['ちょ', 'cho'],
    ['にゃ', 'nya'], ['にゅ', 'nyu'], ['にょ', 'nyo'],
    ['ひゃ', 'hya'], ['ひゅ', 'hyu'], ['ひょ', 'hyo'],
    ['みゃ', 'mya'], ['みゅ', 'myu'], ['みょ', 'myo'],
    ['りゃ', 'rya'], ['りゅ', 'ryu'], ['りょ', 'ryo'],
    ['ぎゃ', 'gya'], ['ぎゅ', 'gyu'], ['ぎょ', 'gyo'],
    ['じゃ', 'ja'], ['じゅ', 'ju'], ['じょ', 'jo'],
    ['びゃ', 'bya'], ['びゅ', 'byu'], ['びょ', 'byo'],
    ['ぴゃ', 'pya'], ['ぴゅ', 'pyu'], ['ぴょ', 'pyo']
];

$katakana_dasar = [
    ['ア', 'a'], ['イ', 'i'], ['ウ', 'u'], ['エ', 'e'], ['オ', 'o'],
    ['カ', 'ka'], ['キ', 'ki'], ['ク', 'ku'], ['ケ', 'ke'], ['コ', 'ko'],
    ['サ', 'sa'], ['シ', 'shi'], ['ス', 'su'], ['セ', 'se'], ['ソ', 'so'],
    ['タ', 'ta'], ['チ', 'chi'], ['ツ', 'tsu'], ['テ', 'te'], ['ト', 'to'],
    ['ナ', 'na'], ['ニ', 'ni'], ['ヌ', 'nu'], ['ネ', 'ne'], ['ノ', 'no'],
    ['ハ', 'ha'], ['ヒ', 'hi'], ['フ', 'fu'], ['ヘ', 'he'], ['ホ', 'ho'],
    ['マ', 'ma'], ['ミ', 'mi'], ['ム', 'mu'], ['メ', 'me'], ['モ', 'mo'],
    ['ヤ', 'ya'], ['', ''], ['ユ', 'yu'], ['', ''], ['ヨ', 'yo'],
    ['ラ', 'ra'], ['リ', 'ri'], ['ル', 'ru'], ['レ', 're'], ['ロ', 'ro'],
    ['ワ', 'wa'], ['', ''], ['ヲ', 'wo'], ['', ''], ['ン', 'n']
];

$katakana_dakuten = [
    ['ガ', 'ga'], ['ギ', 'gi'], ['グ', 'gu'], ['ゲ', 'ge'], ['ゴ', 'go'],
    ['ザ', 'za'], ['ジ', 'ji'], ['ズ', 'zu'], ['ゼ', 'ze'], ['ゾ', 'zo'],
    ['ダ', 'da'], ['ヂ', 'ji'], ['ヅ', 'zu'], ['デ', 'de'], ['ド', 'do'],
    ['バ', 'ba'], ['ビ', 'bi'], ['ブ', 'bu'], ['ベ', 'be'], ['ボ', 'bo'],
    ['パ', 'pa'], ['ピ', 'pi'], ['プ', 'pu'], ['ペ', 'pe'], ['ポ', 'po']
];

$katakana_yoon = [
    ['キャ', 'kya'], ['キュ', 'kyu'], ['キョ', 'kyo'],
    ['シャ', 'sha'], ['シュ', 'shu'], ['ショ', 'sho'],
    ['チャ', 'cha'], ['チュ', 'chu'], ['チョ', 'cho'],
    ['ニャ', 'nya'], ['ニュ', 'nyu'], ['ニョ', 'nyo'],
    ['ヒャ', 'hya'], ['ヒュ', 'hyu'], ['ヒョ', 'hyo'],
    ['ミャ', 'mya'], ['ミュ', 'myu'], ['ミョ', 'myo'],
    ['リャ', 'rya'], ['リュ', 'ryu'], ['リョ', 'ryo'],
    ['ギャ', 'gya'], ['ギュ', 'gyu'], ['ギョ', 'gyo'],
    ['ジャ', 'ja'], ['ジュ', 'ju'], ['ジョ', 'jo'],
    ['ビャ', 'bya'], ['ビュ', 'byu'], ['ビョ', 'byo'],
    ['ピャ', 'pya'], ['ピュ', 'pyu'], ['ピョ', 'pyo']
];

$katakana_serapan = [
    ['ファ', 'fa'], ['フィ', 'fi'], ['フェ', 'fe'], ['フォ', 'fo'], ['ティ', 'ti'],
    ['ディ', 'di'], ['デュ', 'dyu'], ['シェ', 'she'], ['ジェ', 'je'], ['チェ', 'che'],
    ['ヴァ', 'va'], ['ヴィ', 'vi'], ['ヴ', 'vu'], ['ヴェ', 've'], ['ヴォ', 'vo']
];

$dasar = ($jenis === 'katakana') ? $katakana_dasar : $hiragana_dasar;
$dakuten = ($jenis === 'katakana') ? $katakana_dakuten : $hiragana_dakuten;
$yoon = ($jenis === 'katakana') ? $katakana_yoon : $hiragana_yoon;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Kana Lengkap - Japan Sekai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="brand">Japan Sekai</a>
        <ul class="nav-links">
            <li><a href="../index.php">Beranda</a></li>
            <li><a href="kana.php" class="active">Kana</a></li>
            <li><a href="kanji.php">Kanji N5</a></li>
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
        <h1>Tabel Huruf <?php echo ucfirst($jenis); ?></h1>
        <div class="tab-group" style="margin-bottom: 0;">
            <a href="kana.php?jenis=hiragana" class="btn <?php echo $jenis === 'hiragana' ? 'btn-primary' : 'btn-secondary'; ?>">Hiragana (ひらがな)</a>
            <a href="kana.php?jenis=katakana" class="btn <?php echo $jenis === 'katakana' ? 'btn-primary' : 'btn-secondary'; ?>">Katakana (カタカナ)</a>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 17px; margin-bottom: 14px; color: #162b49;">1. Gojuon (Huruf Dasar)</h2>
        <div class="kana-grid">
            <?php foreach ($dasar as $item): ?>
                <?php if ($item[0] === ''): ?>
                    <div class="kana-box empty"></div>
                <?php else: ?>
                    <div class="kana-box">
                        <div class="kana-char"><?php echo $item[0]; ?></div>
                        <div class="kana-romaji"><?php echo $item[1]; ?></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <h2 style="font-size: 17px; margin-bottom: 14px; color: #162b49;">2. Dakuten & Handakuten (Tenten & Maru)</h2>
        <div class="kana-grid">
            <?php foreach ($dakuten as $item): ?>
                <div class="kana-box">
                    <div class="kana-char"><?php echo $item[0]; ?></div>
                    <div class="kana-romaji"><?php echo $item[1]; ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 style="font-size: 17px; margin-bottom: 14px; color: #162b49;">3. Yoon (Kombinasi Bunyi Kecil ゃ・ゅ・ょ)</h2>
        <div class="kana-grid" style="grid-template-columns: repeat(3, 1fr);">
            <?php foreach ($yoon as $item): ?>
                <div class="kana-box">
                    <div class="kana-char"><?php echo $item[0]; ?></div>
                    <div class="kana-romaji"><?php echo $item[1]; ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($jenis === 'katakana'): ?>
            <h2 style="font-size: 17px; margin-bottom: 14px; color: #162b49;">4. Katakana Serapan Asing (Gairaigo)</h2>
            <div class="kana-grid">
                <?php foreach ($katakana_serapan as $item): ?>
                    <div class="kana-box">
                        <div class="kana-char"><?php echo $item[0]; ?></div>
                        <div class="kana-romaji"><?php echo $item[1]; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2 style="font-size: 17px; margin-bottom: 12px; color: #162b49;">Aturan Bunyi Khusus (Sokuon & Chouon)</h2>
        <table>
            <thead>
                <tr>
                    <th>Jenis Aturan</th>
                    <th>Simbol</th>
                    <th>Cara Baca & Contoh Kata</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Sokuon (Konsonan Ganda)</strong></td>
                    <td class="jp-text">っ / ッ</td>
                    <td class="jp-text">Menggandakan huruf konsonan berikutnya: きって (kitte = prangko), がっこう (gakkou = sekolah), コップ (koppu = gelas).</td>
                </tr>
                <tr>
                    <td><strong>Chouon (Vokal Panjang Hiragana)</strong></td>
                    <td class="jp-text">あ・い・う・え・お</td>
                    <td class="jp-text">Memanjangkan vokal 2 ketukan: おかあさん (okaasan), おにいさん (oniisan), くうこう (kuukou), せんせい (sensei = dibaca sensee), おおきい (ookii).</td>
                </tr>
                <tr>
                    <td><strong>Chouon (Vokal Panjang Katakana)</strong></td>
                    <td class="jp-text">ー</td>
                    <td class="jp-text">Tanda strip memanjangkan vokal sebelumnya: コーヒー (koohii = kopi), ノート (nooto = buku catatan), スーパー (suupaa = supermarket).</td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>