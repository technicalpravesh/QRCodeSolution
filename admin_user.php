<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();
if (!is_admin()) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found");
}

// Fetch orgs
$orgsStmt = $pdo->prepare("SELECT * FROM orgs WHERE user_id=?");
$orgsStmt->execute([$id]);
$orgs = $orgsStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch QR codes
$qrsStmt = $pdo->prepare("SELECT * FROM qr_codes WHERE org_id IN (SELECT id FROM orgs WHERE user_id=?) ORDER BY created_at DESC LIMIT 20");
$qrsStmt->execute([$id]);
$qrs = $qrsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - User Detail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>User Details: <?= htmlspecialchars($user['email']) ?></h3>
  <p><b>Role:</b> <?= htmlspecialchars($user['role']) ?></p>
  <p><b>Joined:</b> <?= htmlspecialchars($user['created_at']) ?></p>

  <h5 class="mt-4">Organizations</h5>
  <ul>
    <?php foreach($orgs as $o): ?>
      <li><?= htmlspecialchars($o['name']) ?> (Plan: <?= htmlspecialchars($o['plan_code']) ?>)</li>
    <?php endforeach; ?>
  </ul>

  <h5 class="mt-4">Recent QR Codes</h5>
  <table class="table table-sm table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Destination</th>
        <th>Short ID</th>
        <th>Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($qrs as $qr): ?>
      <tr>
        <td><?= $qr['id'] ?></td>
        <td><?= htmlspecialchars($qr['type']) ?></td>
        <td><?= htmlspecialchars($qr['destination_url']) ?></td>
        <td><a href="/r/<?= htmlspecialchars($qr['short_id']) ?>" target="_blank"><?= htmlspecialchars($qr['short_id']) ?></a></td>
        <td><?= htmlspecialchars($qr['created_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
