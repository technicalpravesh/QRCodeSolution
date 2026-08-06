<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') die("Access denied");

$value = isset($_POST['value']) ? (int)$_POST['value'] : 0;
$stmt = $pdo->prepare("INSERT INTO settings (name,value) VALUES ('user_delete_enabled', ?) ON DUPLICATE KEY UPDATE value=VALUES(value)");
$stmt->execute([$value]);

header("Location: dashboard.php#adminPanel");
exit;
?>
