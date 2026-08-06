<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/utils.php";
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pricing</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<header class="border-bottom py-3"><div class="container d-flex align-items-center justify-content-between"><div class="h4 m-0">Pricing</div><?php include __DIR__ . "/partials_nav.php"; ?></div></header>
<div class="container py-5"><div class="row g-4">
  <div class="col-md-4"><div class="card p-3"><h4>Free</h4><p>Up to 50 QRs</p></div></div>
  <div class="col-md-4"><div class="card p-3 border-primary"><h4>Pro</h4><p>Up to 1000 QRs</p></div></div>
  <div class="col-md-4"><div class="card p-3"><h4>Enterprise</h4><p>Custom</p></div></div>
</div></div>
</body></html>
