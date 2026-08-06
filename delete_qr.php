<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/auth.php"; require_login();
$user=current_user();
$org=$pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1"); $org->execute([$user['id']]); $org=$org->fetch(PDO::FETCH_ASSOC);
$id=(int)($_GET['id'] ?? 0);
$ps=$pdo->prepare("DELETE FROM qr_codes WHERE id=? AND org_id=?"); $ps->execute([$id,$org['id']]);
header("Location: dashboard.php"); exit;
