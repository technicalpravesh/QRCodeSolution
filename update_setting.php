<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied");
}

$enabled = isset($_POST['user_delete_enabled']) ? 1 : 0;

$stmt = $pdo->prepare("INSERT INTO settings (name, value) VALUES ('user_delete_enabled', ?) 
                       ON DUPLICATE KEY UPDATE value=?");
$stmt->execute([$enabled, $enabled]);

header("Location: dashboard.php#systemSettings");
exit;
?>
