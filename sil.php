<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $sil = $db->prepare("DELETE FROM sarkilar WHERE id = ?");
    $sil->execute([$id]);
}

header('Location: index.php');
exit;
