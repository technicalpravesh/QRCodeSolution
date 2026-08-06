<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/utils.php"; require_once __DIR__ . "/auth.php";
$menu = $pdo->query("SELECT * FROM menus WHERE position='header' ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$items = []; if ($menu && !empty($menu['items_json'])) { $items = json_decode($menu['items_json'], true); }
?>
<nav class="d-flex gap-3">
<?php foreach($items as $it): ?>
  <a class="nav-link" href="<?= e($it['href']) ?>"><?= e($it['label']) ?></a>
<?php endforeach; ?>
<?php if (is_logged_in()): ?>
  <a class="nav-link" href="/dashboard.php">Dashboard</a>
  <a class="nav-link" href="/logout.php">Logout</a>
<?php else: ?>
  <a class="nav-link" href="/login.php">Login</a>
<?php endif; ?>
</nav>
