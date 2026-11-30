<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = trim($_POST['ad'] ?? '');
    $sanatci_id = (int)($_POST['sanatci_id'] ?? 0);
    $album_id = (int)($_POST['album_id'] ?? 0);

    if ($ad !== '' && $sanatci_id > 0 && $album_id > 0) {
        $ekle = $db->prepare("INSERT INTO sarkilar (ad, sanatci_id, album_id) VALUES (?, ?, ?)");
        $ekle->execute([$ad, $sanatci_id, $album_id]);
    }
    header('Location: index.php');
    exit;
}

$ara = trim($_GET['ara'] ?? '');

$sql = "SELECT s.id, s.ad AS sarki_adi, sn.ad AS sanatci_adi, a.ad AS album_adi, a.yil
        FROM sarkilar s
        INNER JOIN sanatcilar sn ON s.sanatci_id = sn.id
        INNER JOIN albumler a ON s.album_id = a.id";

if ($ara !== '') {
    $sql .= " WHERE s.ad LIKE ? OR sn.ad LIKE ? OR a.ad LIKE ?";
    $sql .= " ORDER BY s.id DESC";
    $sorgu = $db->prepare($sql);
    $terim = '%' . $ara . '%';
    $sorgu->execute([$terim, $terim, $terim]);
} else {
    $sql .= " ORDER BY s.id DESC";
    $sorgu = $db->query($sql);
}

$sarkilar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
$sanatcilar = $db->query("SELECT * FROM sanatcilar ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);
$albumler = $db->query("SELECT * FROM albumler ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Müzik Kataloğu</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        form { margin-bottom: 20px; padding: 12px; background: #f4f4f4; border-radius: 5px; }
        input, select, button { padding: 6px; margin-right: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        a { margin-right: 8px; }
    </style>
</head>
<body>
    <h2>Müzik Kataloğu (Toplam: <?php echo count($sarkilar); ?> kayıt)</h2>

    <form method="GET" action="index.php">
        <input type="text" name="ara" placeholder="Şarkı, sanatçı veya albüm ara..." value="<?php echo htmlspecialchars($ara); ?>">
        <button type="submit">Ara</button>
        <?php if ($ara !== ''): ?>
            <a href="index.php">Temizle</a>
        <?php endif; ?>
    </form>

    <form method="POST" action="index.php">
        <strong>Yeni Şarkı Ekle:</strong>
        <input type="text" name="ad" placeholder="Şarkı adı" required>
        <select name="sanatci_id" required>
            <option value="">Sanatçı Seç</option>
            <?php foreach ($sanatcilar as $sn): ?>
                <option value="<?php echo $sn['id']; ?>"><?php echo htmlspecialchars($sn['ad']); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="album_id" required>
            <option value="">Albüm Seç</option>
            <?php foreach ($albumler as $a): ?>
                <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['ad']); ?> (<?php echo $a['yil']; ?>)</option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Ekle</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Şarkı Adı</th>
            <th>Sanatçı</th>
            <th>Albüm</th>
            <th>Yıl</th>
            <th>İşlemler</th>
        </tr>
        <?php foreach ($sarkilar as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['sarki_adi']); ?></td>
                <td><?php echo htmlspecialchars($s['sanatci_adi']); ?></td>
                <td><?php echo htmlspecialchars($s['album_adi']); ?></td>
                <td><?php echo $s['yil']; ?></td>
                <td>
                    <a href="duzenle.php?id=<?php echo $s['id']; ?>">Düzenle</a>
                    <a href="sil.php?id=<?php echo $s['id']; ?>" onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">Sil</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
