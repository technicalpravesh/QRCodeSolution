<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied.");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT id, username FROM users WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$target = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$target) die("User not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPass = $_POST['password'] ?? '';
    if (strlen($newPass) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$hash, $id]);
        header("Location: dashboard.php?msg=Password reset");
        exit;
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
<body class="container py-5">

<h3>Reset Password for <?= htmlspecialchars($target['username']) ?></h3>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">New Password</label>
    <input type="password" name="password" class="form-control">
  </div>
  <button class="btn btn-primary">Reset</button>
  <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
