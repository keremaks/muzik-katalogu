<?php
$db = new PDO('sqlite:' . __DIR__ . '/muzik.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$db->exec("CREATE TABLE IF NOT EXISTS sanatcilar (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ad TEXT NOT NULL,
    ulke TEXT NOT NULL
)");

$db->exec("CREATE TABLE IF NOT EXISTS albumler (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ad TEXT NOT NULL,
    yil INTEGER NOT NULL,
    sanatci_id INTEGER NOT NULL,
    FOREIGN KEY (sanatci_id) REFERENCES sanatcilar(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS sarkilar (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ad TEXT NOT NULL,
    sanatci_id INTEGER NOT NULL,
    album_id INTEGER NOT NULL,
    FOREIGN KEY (sanatci_id) REFERENCES sanatcilar(id),
    FOREIGN KEY (album_id) REFERENCES albumler(id)
)");

$kayitSayisi = (int)$db->query("SELECT COUNT(*) FROM sarkilar")->fetchColumn();

if ($kayitSayisi === 0) {
    $db->beginTransaction();

    $sanatcilar = [
        ['Tarkan', 'Türkiye'],
        ['Serdar Ortaç', 'Türkiye'],
        ['Kendrick Lamar', 'ABD'],
        ['Sezen Aksu', 'Türkiye'],
        ['Duman', 'Türkiye'],
        ['Barış Manço', 'Türkiye'],
        ['Teoman', 'Türkiye'],
        ['maNga', 'Türkiye'],
        ['The Weeknd', 'Kanada'],
        ['Eminem', 'ABD']
    ];
    $stSanatci = $db->prepare("INSERT INTO sanatcilar (ad, ulke) VALUES (?, ?)");
    foreach ($sanatcilar as $s) {
        $stSanatci->execute($s);
    }

    $albumler = [
        ['Ölürüm Sana', 1997, 1],
        ['Karma', 2001, 1],
        ['Kara Kedi', 2010, 2],
        ['Mesafe', 2006, 2],
        ['GNX', 2024, 3],
        ['DAMN.', 2017, 3],
        ['Gülümse', 1991, 4],
        ['Deli Kızın Türküsü', 1993, 4],
        ['Belki Alışman Lazım', 2002, 5],
        ['Darmaduman', 2013, 5],
        ['Sözüm Meclisten Dışarı', 1981, 6],
        ['Yeni Bir Gün', 1979, 6],
        ['Onyedi', 2000, 7],
        ['Gönülçelen', 2001, 7],
        ['Şehr-i Hüzün', 2009, 8],
        ['maNga', 2004, 8],
        ['After Hours', 2020, 9],
        ['Starboy', 2016, 9],
        ['The Eminem Show', 2002, 10],
        ['Recovery', 2010, 10]
    ];
    $stAlbum = $db->prepare("INSERT INTO albumler (ad, yil, sanatci_id) VALUES (?, ?, ?)");
    foreach ($albumler as $a) {
        $stAlbum->execute($a);
    }

    $sarkilar = [
        ['Şımarık', 1, 1], ['İkimizin Yerine', 1, 1], ['Ölürüm Sana', 1, 1], ['Salına Salına Sinsice', 1, 1], ['Kır Zincirlerini', 1, 1],
        ['Kuzu Kuzu', 1, 2], ['Hüp', 1, 2], ['Ay', 1, 2], ['Verme', 1, 2], ['Taş', 1, 2],
        ['Poşet', 2, 3], ['Kara Kedi', 2, 3], ['Mikrop', 2, 3], ['Yeşil Su', 2, 3], ['Kolayca', 2, 3],
        ['Dansöz', 2, 4], ['Gitme', 2, 4], ['Sor', 2, 4], ['Mesafe', 2, 4], ['Gel De', 2, 4],
        ['squabble up', 3, 5], ['luther', 3, 5], ['tv off', 3, 5], ['wacced out murals', 3, 5], ['hey now', 3, 5],
        ['DNA.', 3, 6], ['HUMBLE.', 3, 6], ['LOYALTY.', 3, 6], ['ELEMENT.', 3, 6], ['LOVE.', 3, 6],
        ['Hadi Bakalım', 4, 7], ['Tutsak', 4, 7], ['Ne Kavgam Bitti Ne Sevdam', 4, 7], ['Gülümse', 4, 7], ['Vazgeçtim', 4, 7],
        ['Küçüğüm', 4, 8], ['Masum Değiliz', 4, 8], ['Kalbim Ege\'de Kaldı', 4, 8], ['Adem Olan Anlar', 4, 8], ['Sude', 4, 8],
        ['Bu Akşam', 5, 9], ['Her Şeyi Yak', 5, 9], ['Oje', 5, 9], ['Belki Alışman Lazım', 5, 9], ['Ah', 5, 9],
        ['Yürek', 5, 10], ['Melankoli', 5, 10], ['Helal Olsun', 5, 10], ['Eyvallah', 5, 10], ['Öyle Dertli', 5, 10],
        ['Alla Beni Pulla Beni', 6, 11], ['Arkadaşım Eşek', 6, 11], ['Gülpembe', 6, 11], ['Dönence', 6, 11], ['Ali Yazar Veli Bozar', 6, 11],
        ['Sarı Çizmeli Mehmet Ağa', 6, 12], ['Aynalı Kemer', 6, 12], ['Gesi Bağları', 6, 12], ['Ne Ola Yar Ola', 6, 12], ['Bir Selam Sana', 6, 12],
        ['Paramparça', 7, 13], ['İki Yabancı', 7, 13], ['17', 7, 13], ['Rüzgar Gülü', 7, 13], ['Sürpriz', 7, 13],
        ['Gönülçelen', 7, 14], ['İstanbul\'da Sonbahar', 7, 14], ['Zamparanın Ölümü', 7, 14], ['İstasyon İnsanları', 7, 14], ['Anlıyorsun Değil Mi', 7, 14],
        ['Dünyanın Sonuna Doğmuşum', 8, 15], ['Beni Benimle Bırak', 8, 15], ['Cevapsız Sorular', 8, 15], ['Evdeki Ses', 8, 15], ['Hayat Bu İşte', 8, 15],
        ['Bir Kadın Çizeceksin', 8, 16], ['Bitti Rüya', 8, 16], ['Dursun Zaman', 8, 16], ['Kal Yanımda', 8, 16], ['Yalan', 8, 16],
        ['Blinding Lights', 9, 17], ['Save Your Tears', 9, 17], ['Heartless', 9, 17], ['In Your Eyes', 9, 17], ['After Hours', 9, 17],
        ['Starboy', 9, 18], ['I Feel It Coming', 9, 18], ['Die For You', 9, 18], ['Reminder', 9, 18], ['Party Monster', 9, 18],
        ['Without Me', 10, 19], ['Cleanin\' Out My Closet', 10, 19], ['Sing For The Moment', 10, 19], ['Till I Collapse', 10, 19], ['Superman', 10, 19],
        ['Not Afraid', 10, 20], ['Love The Way You Lie', 10, 20], ['No Love', 10, 20], ['Space Bound', 10, 20], ['Cold Wind Blows', 10, 20]
    ];
    $stSarki = $db->prepare("INSERT INTO sarkilar (ad, sanatci_id, album_id) VALUES (?, ?, ?)");
    foreach ($sarkilar as $sk) {
        $stSarki->execute($sk);
    }

    $db->commit();
}
