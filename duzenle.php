<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = trim($_POST['ad'] ?? '');
    $sanatci_id = (int)($_POST['sanatci_id'] ?? 0);
    $album_id = (int)($_POST['album_id'] ?? 0);

    if ($ad !== '' && $sanatci_id > 0 && $album_id > 0) {
        $guncelle = $db->prepare("UPDATE sarkilar SET ad = ?, sanatci_id = ?, album_id = ? WHERE id = ?");
        $guncelle->execute([$ad, $sanatci_id, $album_id, $id]);
    }
    header('Location: index.php');
    exit;
}

$sorgu = $db->prepare("SELECT * FROM sarkilar WHERE id = ?");
$sorgu->execute([$id]);
$sarki = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$sarki) {
    header('Location: index.php');
    exit;
}

$sanatcilar = $db->query("SELECT * FROM sanatcilar ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);
$albumler = $db->query("SELECT * FROM albumler ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şarkı Düzenle</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; }
        label { display: block; margin-top: 12px; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; }
        button { margin-top: 15px; padding: 8px 16px; }
    </style>
</head>
<body>
    <h2>Şarkı Düzenle</h2>
    <form method="POST">
        <label>Şarkı Adı:</label>
        <input type="text" name="ad" value="<?php echo htmlspecialchars($sarki['ad']); ?>" required>

        <label>Sanatçı:</label>
        <select name="sanatci_id" required>
            <?php foreach ($sanatcilar as $sn): ?>
                <option value="<?php echo $sn['id']; ?>" <?php if ($sn['id'] == $sarki['sanatci_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($sn['ad']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Albüm:</label>
        <select name="album_id" required>
            <?php foreach ($albumler as $a): ?>
                <option value="<?php echo $a['id']; ?>" <?php if ($a['id'] == $sarki['album_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($a['ad']); ?> (<?php echo $a['yil']; ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Kaydet</button>
        <a href="index.php" style="margin-left: 10px;">İptal</a>
    </form>
</body>
</html>
