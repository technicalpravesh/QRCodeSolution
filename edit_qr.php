<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/auth.php"; require_login(); require_once __DIR__ . "/utils.php";
$user=current_user();
$org=$pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1"); $org->execute([$user['id']]); $org=$org->fetch(PDO::FETCH_ASSOC);
$id=(int)($_GET['id'] ?? 0);
$ps=$pdo->prepare("SELECT * FROM qr_codes WHERE id=? AND org_id=? LIMIT 1"); $ps->execute([$id,$org['id']]); $qr=$ps->fetch(PDO::FETCH_ASSOC);
if(!$qr) die("QR not found");
if($_SERVER['REQUEST_METHOD']==='POST'){
  $type=$_POST['type'] ?? $qr['type']; $dest=$_POST['destination_url'] ?? $qr['destination_url']; $custom=trim($_POST['custom'] ?? ($qr['custom_short'] ?? ''));
  $meta_raw=$_POST['meta_raw'] ?? ''; $meta=json_decode($meta_raw, true); if(!is_array($meta)) $meta=[];
  $ps=$pdo->prepare("UPDATE qr_codes SET type=?, destination_url=?, custom_short=?, meta_json=? WHERE id=? AND org_id=?");
  $ps->execute([$type,$dest,$custom?:null,json_encode($meta),$qr['id'],$org['id']]); header("Location: dashboard.php"); exit;
}
$meta=json_decode($qr['meta_json'] ?? "{}", true) ?: [];
?>
<!doctype html><html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit QR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4"><div class="card"><div class="card-body">
  <h4 class="mb-3">Edit QR #<?= e($qr['id']) ?></h4>
  <form method="post">
    <div class="row g-3">
      <div class="col-md-3"><label class="form-label">Type</label><select name="type" class="form-select"><?php foreach(['url','email','phone','sms','vcard','wifi','location','text'] as $t): ?><option value="<?= e($t) ?>" <?= $qr['type']===$t?'selected':'' ?>><?= e(strtoupper($t)) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3"><label class="form-label">Custom short</label><input class="form-control" name="custom" value="<?= e($qr['custom_short']) ?>" placeholder="my-offer"></div>
      <div class="col-md-6"><label class="form-label">Destination URL (for URL type)</label><input class="form-control" name="destination_url" value="<?= e($qr['destination_url']) ?>"></div>
      <div class="col-12"><label class="form-label">Meta (JSON, advanced)</label><textarea class="form-control" name="meta_raw" rows="6"><?= e(json_encode($meta, JSON_PRETTY_PRINT)) ?></textarea></div>
      <div class="col-12"><button class="btn btn-primary">Save</button> <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a></div>
    </div>
  </form>
</div></div></div>
</body></html>
