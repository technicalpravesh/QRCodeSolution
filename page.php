<?php
require_once __DIR__ . "/db.php";

$slug = $_GET['slug'] ?? 'home';

$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$page) {
    http_response_code(404);
    $page = [
        'title' => 'Page Not Found',
        'body'  => '<p>Sorry, this page does not exist.</p>'
    ];
}

function e($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= e($page['title']) ?> - QR Code Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <div class="logo"><a href="/">QR<span>Code</span>Solution</a></div>
    <?php
      $menu = $pdo->query("SELECT items_json FROM menus WHERE position='header' LIMIT 1")->fetchColumn();
      if ($menu) {
          $items = json_decode($menu, true);
          echo '<nav><ul>';
          foreach ($items as $it) {
              echo '<li><a href="'.e($it['href']).'">'.e($it['label']).'</a></li>';
          }
          echo '</ul></nav>';
      }
    ?>
  </div>
</header>

<main class="container">
  <h1><?= e($page['title']) ?></h1>
  <div class="page-body">
    <?= $page['body'] ?>
  </div>
</main>

<footer class="site-footer">
  <div class="container">© <?= date('Y') ?> QR Code Solution</div>
</footer>
</body>
</html>
