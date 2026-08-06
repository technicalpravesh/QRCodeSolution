<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied.");
}

// Update setting if submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value = isset($_POST['value']) ? (int)$_POST['value'] : 0;
    $stmt = $pdo->prepare("INSERT INTO settings (name, value)
                           VALUES ('user_delete_enabled', ?)
                           ON DUPLICATE KEY UPDATE value=?");
    $stmt->execute([$value, $value]);
    header("Location: settings.php?success=1");
    exit;
}

// Get current setting
$stmt = $pdo->prepare("SELECT value FROM settings WHERE name='user_delete_enabled' LIMIT 1");
$stmt->execute();
$current = $stmt->fetchColumn();
$user_delete_enabled = $current !== false ? (int)$current : 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Settings - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Settings</h3>
    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
  </div>

  <?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success">✅ Settings updated successfully.</div>
  <?php endif; ?>

  <form method="post" class="card p-4 shadow-sm">
    <h5>User Delete Button Visibility</h5>
    <div class="form-check my-2">
      <input class="form-check-input" type="radio" name="value" id="enable" value="1" <?= $user_delete_enabled ? 'checked' : '' ?>>
      <label class="form-check-label" for="enable">Enabled — Users can delete their QRs</label>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="radio" name="value" id="disable" value="0" <?= !$user_delete_enabled ? 'checked' : '' ?>>
      <label class="form-check-label" for="disable">Disabled — Only Admin can delete</label>
    </div>
    <button class="btn btn-primary">Save Settings</button>
  </form>
</div>
</body>
</html>
