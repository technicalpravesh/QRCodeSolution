<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();
require_once __DIR__ . "/utils.php";

$user = current_user();
$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validation
    if ($current === '' || $new === '' || $confirm === '') {
        $errors[] = "All fields are required.";
    } elseif ($new !== $confirm) {
        $errors[] = "New passwords do not match.";
    } else {
        // Check current password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id=?");
        $stmt->execute([$user['id']]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($current, $hash)) {
            $errors[] = "Current password is incorrect.";
        } else {
            // Update password
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
            $upd->execute([$newHash, $user['id']]);
            $success = "Password successfully updated!";
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Change Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<?php if ($success): ?>
<meta http-equiv="refresh" content="3;url=dashboard.php">
<?php endif; ?>
</head>
<body>
<header class="border-bottom py-3">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="h5 m-0">Change Password</div>
    <div>
      <a class="btn btn-sm btn-outline-secondary" href="dashboard.php">Back to Dashboard</a>
    </div>
  </div>
</header>

<div class="container py-4" style="max-width:600px;">
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success">
      <?= e($success) ?><br>
      Redirecting to dashboard in 3 seconds...
    </div>
  <?php endif; ?>

  <?php if (!$success): ?>
  <div class="card">
    <div class="card-body">
      <h4 class="card-title mb-3">Update Your Password</h4>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Current Password</label>
          <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Password</button>
      </form>
    </div>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
