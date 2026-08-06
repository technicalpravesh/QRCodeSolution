<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied");
}

$id = $_GET['id'] ?? null;
if (!$id) die("Missing user ID");

// Fetch target user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$target = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$target) die("User not found");

// Prevent resetting your own password here (use profile page instead)
if ($id == $user['id']) {
    die("You cannot reset your own password here.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($password && $password === $confirm) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?");
        $stmt->execute([$hash, $id]);

        header("Location: dashboard.php#adminPanel");
        exit;
    } else {
        $error = "Passwords do not match or are empty.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h3>Reset Password for <?= htmlspecialchars($target['username']) ?></h3>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post" class="mt-3">
    <div class="mb-3">
      <label class="form-label">New Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="confirm" class="form-control" required>
    </div>
    <button class="btn btn-warning">Reset Password</button>
    <a class="btn btn-secondary" href="dashboard.php#adminPanel">Cancel</a>
  </form>
</body>
</html>
