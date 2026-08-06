<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/auth.php"; require_login(); require_once __DIR__ . "/utils.php";
$user=current_user();
$org=$pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1"); $org->execute([$user['id']]); $org=$org->fetch(PDO::FETCH_ASSOC);
$id=(int)($_GET['id'] ?? 0);
$ps=$pdo->prepare("SELECT * FROM qr_codes WHERE id=? AND org_id=? LIMIT 1"); $ps->execute([$id,$org['id']]); $qr=$ps->fetch(PDO::FETCH_ASSOC);
if(!$qr) die("QR not found");
$ps=$pdo->prepare("SELECT DATE(created_at) d, COUNT(*) c FROM visits WHERE qr_id=? GROUP BY DATE(created_at) ORDER BY d"); $ps->execute([$qr['id']]); $series=$ps->fetchAll(PDO::FETCH_ASSOC);
$labels=array_column($series,'d'); $data=array_map('intval', array_column($series,'c'));
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Analytics</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head><body class="bg-light">
<div class="container py-4">
  <div class="mb-3"><a class="btn btn-outline-secondary btn-sm" href="dashboard.php">&larr; Back</a></div>
  <div class="card"><div class="card-body">
    <h4 class="mb-3">Analytics for <?= e($qr['short_id']) ?> (<?= e($qr['type']) ?>)</h4>
    <canvas id="chart" height="120"></canvas>
  </div></div>
</div>
<script>
const ctx=document.getElementById('chart');
new Chart(ctx,{type:'line',data:{labels: <?= json_encode($labels) ?>,datasets:[{label:'Scans',data: <?= json_encode($data) ?> }]},options:{responsive:true,tension:0.3}});
</script>
</body></html>
