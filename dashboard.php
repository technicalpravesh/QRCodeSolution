<?php
$page_title = "Dashboard - QR Code Solution";
include "header.php";

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/utils.php";
require_login();

/* ===========================================
   LOCAL CACHED QR THUMBNAIL GENERATOR
   =========================================== */
function getCachedQrThumb($shortId, $url){

    $dir = __DIR__ . "/qr_images";

    // Create cache folder if missing
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }

    $file = "$dir/{$shortId}.png";      // server file path
    $web  = "qr_images/{$shortId}.png"; // browser-accessible path

    // Already generated? → Return cached file
    if(file_exists($file)){
        return $web . "?v=" . filemtime($file);
    }

    // Generate thumbnail using local phpqrcode
    require_once __DIR__ . "/phpqrcode/qrlib.php";

    // Create 120px QR
    QRcode::png($url, $file, QR_ECLEVEL_L, 3, 2);

    return $web . "?v=" . filemtime($file);
}

/* ===========================================
   LOAD USER + ORG
   =========================================== */
$user = current_user();

// Ensure organization exists
$orgStmt = $pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1");
$orgStmt->execute([$user['id']]);
$org = $orgStmt->fetch(PDO::FETCH_ASSOC);
if (!$org) {
    $pdo->prepare("INSERT INTO orgs (user_id, name, plan_code) VALUES (?, ?, ?)")
        ->execute([$user['id'], 'Default Org', 'free']);
    $org = ['id' => $pdo->lastInsertId(), 'name' => 'Default Org'];
}

// Fetch admin-controlled delete setting
$stmt = $pdo->prepare("SELECT value FROM settings WHERE name='user_delete_enabled' LIMIT 1");
$stmt->execute();
$setting = $stmt->fetchColumn();
$user_delete_enabled = $setting !== false ? (int)$setting : 0;

// Admin filter
$filter_user_id = isset($_GET['filter_user_id']) ? (int)$_GET['filter_user_id'] : 0;

/* ===========================================
   FETCH QRS
   =========================================== */
if ($user['role'] === 'admin') {

    if ($filter_user_id > 0) {
        $qrStmt = $pdo->prepare("SELECT q.*, 
            (SELECT COUNT(*) FROM visits v WHERE v.qr_id=q.id) scans,
            COALESCE(p.name,'(No Project)') project_name,
            u.username AS owner_name
            FROM qr_codes q
            LEFT JOIN projects p ON p.id=q.project_id
            LEFT JOIN orgs o ON q.org_id=o.id
            LEFT JOIN users u ON o.user_id=u.id
            WHERE u.id=?
            ORDER BY q.id DESC");
        $qrStmt->execute([$filter_user_id]);
    } else {
        $qrStmt = $pdo->query("SELECT q.*, 
            (SELECT COUNT(*) FROM visits v WHERE v.qr_id=q.id) scans,
            COALESCE(p.name,'(No Project)') project_name,
            u.username AS owner_name
            FROM qr_codes q
            LEFT JOIN projects p ON p.id=q.project_id
            LEFT JOIN orgs o ON q.org_id=o.id
            LEFT JOIN users u ON o.user_id=u.id
            ORDER BY q.id DESC");
    }

    $qrs = $qrStmt->fetchAll(PDO::FETCH_ASSOC);

} else {

    $q = $pdo->prepare("SELECT q.*, 
        (SELECT COUNT(*) FROM visits v WHERE v.qr_id=q.id) scans,
        COALESCE(p.name,'(No Project)') project_name
        FROM qr_codes q
        LEFT JOIN projects p ON p.id=q.project_id
        WHERE q.org_id=?
        ORDER BY q.id DESC");
    $q->execute([$org['id']]);
    $qrs = $q->fetchAll(PDO::FETCH_ASSOC);
}

/* ===========================================
   PROJECTS
   =========================================== */
$ps = $pdo->prepare("SELECT * FROM projects WHERE org_id=? ORDER BY id DESC");
$ps->execute([$org['id']]);
$projects = $ps->fetchAll(PDO::FETCH_ASSOC);

/* ===========================================
   ADMIN USERS (for filter)
   =========================================== */
if ($user['role']==='admin') {
    $usersStmt = $pdo->query("SELECT id, username FROM users ORDER BY username ASC");
    $allUsers = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<section class="container py-5">

  <!-- Dashboard Header -->
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold mb-0">Dashboard</h2>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <a class="btn btn-sm btn-outline-secondary" href="index.php">🏠 Home</a>
      <a class="btn btn-sm btn-outline-warning" href="bulk_qr.php">📤 Bulk Upload</a>
      <?php if ($user['role']==='admin'): ?>
        <a class="btn btn-sm btn-outline-primary" href="settings.php">⚙️ Settings</a>
        <a class="btn btn-sm btn-outline-success" href="users_list.php">👥 All Users</a>
        <a class="btn btn-sm btn-outline-dark" href="manage_zips.php">🗂 Manage ZIP Files</a>
      <?php endif; ?>
      <a class="btn btn-sm btn-outline-info" href="contact.php">💬 Message</a>
      <a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a>
    </div>
  </div>

  <!-- Alerts -->
  <?php if (isset($_GET['bulk_success'])): ?>
    <div class="alert alert-<?= ($_GET['bulk_success']>0?'success':'warning') ?>">
      <?= $_GET['bulk_success']>0 ? "✅ Created {$_GET['bulk_success']} QR codes." : "⚠️ No QR codes created." ?>
    </div>
  <?php endif; ?>

  <!-- Create QR Section -->
  <div class="card mb-5 shadow-sm border-0">
    <div class="card-body">
      <h4 class="mb-3 fw-semibold">Create New QR Code</h4>
      <form class="row g-3" method="post" action="create_qr.php">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select class="form-select" name="type" id="qrType">
            <option value="url">URL</option>
            <option value="text">Text</option>
            <option value="email">Email</option>
            <option value="phone">Phone</option>
            <option value="wifi">Wi-Fi</option>
            <option value="vcard">vCard</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Project</label>
          <select class="form-select" name="project_id">
            <option value="">(None)</option>
            <?php foreach($projects as $p): ?>
              <option value="<?= e($p['id']) ?>"><?= e($p['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Custom Short</label>
          <input type="text" class="form-control" name="custom" placeholder="my-link">
        </div>
        <div class="col-md-12" id="typeFields">
          <label class="form-label">Destination URL</label>
          <input class="form-control" name="destination_url" placeholder="https://example.com">
        </div>
        <div class="col-12">
          <button class="btn btn-primary mt-2">Create QR</button>
        </div>
      </form>
    </div>
  </div>

  <!-- QR Codes Table -->
  <form method="post" action="download_selected_qr.php" id="multiForm">
    <div class="card shadow-sm border-0">
      <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <h4 class="fw-semibold mb-0">QR Codes <?= $user['role']==='admin' ? '(All Users)' : '' ?></h4>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="submit" class="btn btn-outline-primary btn-sm">⬇️ Download Selected as ZIP</button>

            <?php if ($user['role']==='admin'): ?>
              <select name="filter_user_id" class="form-select form-select-sm" onchange="location='?filter_user_id='+this.value">
                <option value="0">All Users</option>
                <?php foreach ($allUsers as $u): ?>
                  <option value="<?= e($u['id']) ?>" <?= $filter_user_id===$u['id']?'selected':'' ?>><?= e($u['username']) ?></option>
                <?php endforeach; ?>
              </select>
            <?php endif; ?>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table align-middle table-hover">
            <thead class="table-light">
              <tr>
                <th><input type="checkbox" id="selectAll" class="form-check-input"></th>
                <th>ID</th>
                <th>QR</th>
                <th>Short</th>
                <th>Type</th>
                <th>Destination</th>
                <th>Scans</th>
                <?php if ($user['role']==='admin') echo "<th>Owner</th>"; ?>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($qrs as $r):

                $shortUrl = $BASE_URL . "/r/" . urlencode($r['short_id']);

                // 🔥 USE LOCAL CACHED PNG
                $qrImg = getCachedQrThumb($r['short_id'], $shortUrl);

              ?>
              <tr>
                <td><input type="checkbox" name="qr_ids[]" value="<?= e($r['id']) ?>" class="form-check-input"></td>
                <td><?= e($r['id']) ?></td>

                <!-- CACHED LOCAL PNG THUMBNAIL -->
                <td><img src="<?= e($qrImg) ?>" width="70"></td>

                <td><a href="<?= e($shortUrl) ?>" target="_blank"><?= e($r['short_id']) ?></a></td>
                <td><?= e($r['type']) ?></td>
                <td class="text-truncate" style="max-width:250px;"><?= e($r['destination_url']) ?></td>
                <td><?= e($r['scans']) ?></td>

                <?php if ($user['role']==='admin') echo "<td>".e($r['owner_name'])."</td>"; ?>

                <td>
                  <a class="btn btn-sm btn-outline-success" href="download_qr.php?id=<?= e($r['id']) ?>">Download</a>
                  <a class="btn btn-sm btn-outline-secondary" href="edit_qr.php?id=<?= e($r['id']) ?>">Edit</a>
                  <?php if ($user['role']==='admin' || $user_delete_enabled): ?>
                    <a class="btn btn-sm btn-outline-danger" href="delete_qr.php?id=<?= e($r['id']) ?>" onclick="return confirm('Delete this QR?')">Delete</a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; if (!$qrs): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No QR codes yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </form>

</section>

<script>
const typeSel = document.getElementById('qrType');
const box = document.getElementById('typeFields');
function renderFields(){
  const t = typeSel.value;
  let html = "";
  if(t==='url') html = `<label class='form-label'>Destination URL</label><input class='form-control' name='destination_url' placeholder='https://example.com'>`;
  else if(t==='text') html = `<label class='form-label'>Text</label><textarea class='form-control' name='plain_text'></textarea>`;
  else html = `<label class='form-label'>Data</label><input class='form-control' name='destination_url'>`;
  box.innerHTML = html;
}
typeSel.addEventListener('change', renderFields);
renderFields();

// Select All checkbox
document.getElementById('selectAll').addEventListener('change', e=>{
  document.querySelectorAll('input[name="qr_ids[]"]').forEach(cb=>cb.checked = e.target.checked);
});
</script>

<?php include "footer.php"; ?>
