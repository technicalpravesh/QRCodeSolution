<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    http_response_code(403);
    echo "Access denied.";
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Prevent deleting self
if ($id === $user['id']) {
    header("Location: dashboard.php?error=Cannot delete yourself");
    exit;
}

// Check user exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$target = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$target) {
    header("Location: dashboard.php?error=User not found");
    exit;
}

// Delete user + related orgs/projects/qrs if needed
$pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);

header("Location: dashboard.php?msg=User deleted");
exit;
