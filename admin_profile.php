<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied");
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'] ?? "";

    if ($username && $email) {
        if (!empty($password)) {
            // Update with new password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password_hash=? WHERE id=?");
            $stmt->execute([$username, $email, $hash, $user['id']]);
        } else {
            // Update without changing password
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=? WHERE id=?");
            $stmt->execute([$username, $email, $user['id']]);
        }
        $success = "Profile updated successfully!";
        // Refresh session user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
        $stmt->execute([$user['id']]);
        $_SESSION['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
        $user = $_SESSION['user'];
    } else {
        $error = "Username and Email are required.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="border-bottom py-3">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="h5 m-0">Welcome, <?= htmlspecialchars($user['username']) ?></div>
    <div>
      <a class="btn btn-sm btn-outline-secondary" href="dashboard.php">Dashboard</a>
      <a class="btn btn-sm btn-outline-secondary" href="logout.php">Logout</a>
    </div>
  </div>
</header>

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title mb-4">👤 Admin Profile</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">New Password (leave blank to keep same)</label>
          <input type="password" name="password" class="form-control">
        </div>

        <div class="col-12 d-flex justify-content-between mt-3">
          <a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>
          <button class="btn btn-primary">💾 Update Profile</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
