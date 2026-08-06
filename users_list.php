<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("<div style='padding:20px;color:red;'>Access denied. You must be an admin.</div>");
}

try {
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY id ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("<div style='padding:20px;color:red;'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>");
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>All Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>All Users</h3>
    <div>
      <a href="add_user.php" class="btn btn-success btn-sm">+ Add User</a>
      <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
  </div>

  <?php if (!$users): ?>
    <div class="alert alert-warning">⚠️ No users found in the database.</div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['id']) ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
          <td>
            <?php if ($u['id'] != $user['id']): ?>
              <a href="edit_user.php?id=<?= htmlspecialchars($u['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="reset_password.php?id=<?= htmlspecialchars($u['id']) ?>" class="btn btn-sm btn-outline-warning">Reset Password</a>
              <a href="delete_user.php?id=<?= htmlspecialchars($u['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">Delete</a>
            <?php else: ?>
              <span class="text-muted">Yourself</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
