<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Access denied");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php#adminPanel");
    exit;
}

// Fetch target user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$target = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$target) {
    die("User not found.");
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'];
    $password = $_POST['password'];

    if ($username && $email && $role) {
        if (!empty($password)) {
            // Update with new password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=?, password_hash=? WHERE id=?");
            $stmt->execute([$username, $email, $role, $hash, $id]);
        } else {
            // Update without changing password
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
            $stmt->execute([$username, $email, $role, $id]);
        }
        header("Location: dashboard.php#adminPanel");
        exit;
    } else {
        $error = "All fields except password are required.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="border-bottom py-3">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="h5 m-0">Welcome, <?= htmlspecialchars($user['username']) ?></div>
    <div>
      <a class="btn btn-sm btn-outline-secondary" href="dashboard.php">Back to Dashboard</a>
      <a class="btn btn-sm btn-outline-secondary" href="logout.php">Logout</a>
    </div>
  </div>
</header>

<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title mb-4">✏️ Edit User</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="username" value="<?= htmlspecialchars($target['username']) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($target['email']) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="user" <?= $target['role']==='user'?'selected':'' ?>>User</option>
            <option value="admin" <?= $target['role']==='admin'?'selected':'' ?>>Admin</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Password (leave blank to keep same)</label>
          <input type="password" name="password" class="form-control">
        </div>

        <div class="col-12 d-flex justify-content-between mt-3">
          <a href="dashboard.php#adminPanel" class="btn btn-secondary">⬅ Cancel</a>
          <button class="btn btn-primary">💾 Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
