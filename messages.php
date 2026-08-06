<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();

// Only admin can access
if ($user['role'] !== 'admin') {
    die("Access denied");
}

// Create table if not exists (safety)
$pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(255),
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Fetch messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Messages - Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header class="border-bottom py-3 bg-light">
  <div class="container d-flex justify-content-between align-items-center">
    <h4 class="m-0">📨 Contact Messages</h4>
    <div>
      <a href="dashboard.php" class="btn btn-outline-primary btn-sm">← Back to Dashboard</a>
      <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
    </div>
  </div>
</header>

<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-3">Received Messages</h5>

      <?php if (count($messages) === 0): ?>
        <div class="alert alert-info">No messages yet.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($messages as $m): ?>
                <tr>
                  <td><?= htmlspecialchars($m['id']) ?></td>
                  <td><?= htmlspecialchars($m['name']) ?></td>
                  <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>"><?= htmlspecialchars($m['email']) ?></a></td>
                  <td style="max-width:350px;"><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                  <td><?= htmlspecialchars($m['created_at']) ?></td>
                  <td>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="btn btn-sm btn-outline-primary">Reply</a>
                    <a href="delete_message.php?id=<?= htmlspecialchars($m['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<footer class="text-center mt-5 py-3 border-top small text-muted">
  © <?= date('Y') ?> QR Code Solution
</footer>
</body>
</html>
