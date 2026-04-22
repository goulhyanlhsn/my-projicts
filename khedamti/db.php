<?php
$pdo = new PDO("mysql:host=localhost;dbname=khedamti;charset=utf8", "root", "");
$stmt = $pdo->query("SELECT * FROM artisans WHERE is_visible = 1 ORDER BY created_at DESC");
$artisans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
