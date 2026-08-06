<?php
/******************************************************
 * QR Code Solution — Full System Health Check
 * Safe: READ-ONLY diagnostics (no schema changes).
 * Upload to public_html/healthcheck.php and run.
 * Delete after use.
 ******************************************************/

// --- Visual setup ---
function badge($ok, $msgOk='OK', $msgFail='FAIL') {
  return $ok
    ? '<span class="b ok">'.$msgOk.'</span>'
    : '<span class="b fail">'.$msgFail.'</span>';
}
function row($label, $status, $details='') {
  echo '<tr><td>'.$label.'</td><td>'.$status.'</td><td>'.$details.'</td></tr>';
}
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// --- Page header ---
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>QR Code Solution — Health Check</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,sans-serif;background:#f6f7fb;color:#111;margin:0}
  header{background:#0f172a;color:#fff;padding:16px 20px}
  header h1{margin:0;font-size:20px}
  .wrap{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:#fff;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.06);margin:16px 0;overflow:hidden}
  .card h2{margin:0;padding:16px 20px;border-bottom:1px solid #eef1f5;font-size:18px;background:#fafbff}
  table{width:100%;border-collapse:collapse}
  td,th{padding:12px 16px;border-bottom:1px solid #eef1f5;vertical-align:top}
  th{background:#fafbff;text-align:left}
  .b{display:inline-block;padding:2px 8px;border-radius:999px;font-size:12px;font-weight:700}
  .ok{background:#e8faf0;color:#0f7a3b;border:1px solid #b8efcd}
  .fail{background:#feecec;color:#a10909;border:1px solid #ffc7c7}
  .warn{background:#fff7e6;color:#8a5200;border:1px solid #ffe1a6}
  code{background:#f4f6fb;padding:2px 6px;border-radius:6px;font-family:ui-monospace,Menlo,Consolas,monospace}
  .muted{color:#667085}
  footer{padding:20px;color:#667085;font-size:13px;text-align:center}
  .note{padding:12px 16px;background:#f0f9ff;border-left:4px solid #38bdf8}
</style>
</head>
<body>
<header><h1>QR Code Solution — Health Check</h1></header>
<div class="wrap">

<?php
// Collect results to compute overall status
$overall = true;

// 1) PHP & extensions
$phpOk = version_compare(PHP_VERSION, '8.1.0', '>=');
$needExt = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl'];
$have = [];
$extOk = true;
foreach ($needExt as $ext) {
  $loaded = extension_loaded($ext);
  $have[$ext] = $loaded;
  if (!$loaded) $extOk = false;
}

echo '<div class="card"><h2>Environment</h2><table>';
row('PHP Version', badge($phpOk, PHP_VERSION, PHP_VERSION), $phpOk ? '' : 'Require PHP 8.1+');
$extList = '';
foreach ($have as $ext=>$loaded) {
  $extList .= '<div>'.badge($loaded, $ext, $ext.' (missing)').'</div>';
}
row('Extensions', badge($extOk), $extList ?: '<span class="muted">n/a</span>');

$overall = $overall && $phpOk && $extOk;

// 2) Load config.php, DB connection
$cfgLoaded = false;
$pdoOk = false;
$baseUrl = null;
$dbErr = '';
$pdo = null;

try {
  $cfgLoaded = @require_once __DIR__.'/config.php';
  $baseUrl = isset($BASE_URL) ? $BASE_URL : null;

  if (isset($pdo) && $pdo instanceof PDO) {
    $pdoOk = true;
    // quick test
    $pdo->query("SELECT 1");
  } else {
    // If config.php didn't define $pdo, try to detect known constants
    if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
      try {
        $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdoOk = true;
      } catch (Throwable $e) {
        $dbErr = $e->getMessage();
      }
    } else {
      $dbErr = "config.php didn’t provide \$pdo or DB_* constants.";
    }
  }
} catch (Throwable $e) {
  $dbErr = $e->getMessage();
}

row('config.php loaded', badge((bool)$cfgLoaded), $cfgLoaded ? '' : 'Place <code>config.php</code> in the same folder');
row('Database connection', badge($pdoOk), $pdoOk ? '' : e($dbErr ?: 'Unknown DB error'));
row('BASE_URL', badge((bool)$baseUrl, $baseUrl ?: '—', 'not set'), $baseUrl ? '' : 'Define <code>$BASE_URL</code> in config.php');

$overall = $overall && $cfgLoaded && $pdoOk;

// 3) Sessions
$sessionOk = false;
try {
  if (session_status() !== PHP_SESSION_ACTIVE) @session_start();
  $_SESSION['__hc_test'] = 'ok';
  $sessionOk = isset($_SESSION['__hc_test']) && $_SESSION['__hc_test']==='ok';
} catch (Throwable $e) { $sessionOk = false; }

row('Session working', badge($sessionOk), $sessionOk ? '' : 'Check session.save_path & permissions');
$overall = $overall && $sessionOk;

echo '</table></div>';

// 4) Files & routing (.htaccess)
$files = [
  'index.php','login.php','logout.php','signup.php','dashboard.php','create_qr.php',
  'edit_qr.php','delete_qr.php','analytics.php','redirect.php','auth.php','utils.php','styles.css'
];
$missing = [];
foreach ($files as $f) if (!file_exists(__DIR__.'/'.$f)) $missing[] = $f;

$ht = __DIR__.'/.htaccess';
$htExists = file_exists($ht);
$htHasRewrite = false;
if ($htExists) {
  $c = @file_get_contents($ht);
  if ($c !== false) {
    $htHasRewrite = (bool)preg_match('/RewriteEngine\s+On/i', $c);
  }
}

echo '<div class="card"><h2>Files & Routing</h2><table>';
row('Required files present', badge(!$missing, 'All present', 'Missing'), $missing ? implode(', ', array_map('e',$missing)) : '');
row('.htaccess present', badge($htExists), $htExists ? '' : 'Create an .htaccess file');
row('RewriteEngine On', badge($htHasRewrite), $htHasRewrite ? '' : 'Enable URL rewriting in .htaccess');

echo '</table>';

if (!$htExists) {
  echo '<div class="note"><strong>Example .htaccess</strong><br><code>RewriteEngine On<br>RewriteCond %{REQUEST_FILENAME} !-f<br>RewriteCond %{REQUEST_FILENAME} !-d<br>RewriteRule ^r/([^/]+)$ redirect.php?short_id=$1 [L,QSA]</code></div>';
}

echo '</div>';

// 5) Database schema
$schemaOk = true;
$details = [];

$expected = [
  'users' => ['id','username','email','password','role','created_at'],
  'orgs' => ['id','user_id','name','plan_code','created_at'],
  'projects' => ['id','org_id','name','created_at'],
  'qr_codes' => ['id','org_id','project_id','type','destination_url','meta_json','short_id','custom_short','created_by','status','expires_at','created_at'],
  'visits' => ['id','qr_id','ip','country','device','os','browser','user_agent','created_at'],
  'menus' => ['id','name','position','items_json','updated_at'],
  'pages' => ['id','slug','title','body','updated_at'],
];

echo '<div class="card"><h2>Database Schema</h2><table>';
echo '<tr><th>Table</th><th>Status</th><th>Missing Columns</th></tr>';

if ($pdoOk) {
  foreach ($expected as $table => $cols) {
    try {
      $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table`");
      $stmt->execute();
      $haveCols = $stmt->fetchAll(PDO::FETCH_COLUMN);
      if (!$haveCols) $haveCols = [];
      $missingCols = array_values(array_diff($cols, $haveCols));
      $ok = empty($missingCols);
      if (!$ok) $schemaOk = false;
      row($table, badge($ok), $ok ? '' : implode(', ', array_map('e',$missingCols)));
    } catch (Throwable $e) {
      $schemaOk = false;
      row($table, badge(false, 'OK', 'Not Found'), 'Table missing: '.e($e->getMessage()));
    }
  }
} else {
  row('—', badge(false, '—', 'DB not connected'), 'Cannot inspect schema without DB connection.');
}

echo '</table></div>';
$overall = $overall && $schemaOk;

// 6) App sanity checks (menu JSON, home page)
$menuOk = null;
$homeOk = null;
$menuErr = '';
$homeErr = '';
if ($pdoOk) {
  try {
    $menuJson = $pdo->query("SELECT items_json FROM menus WHERE position='header' LIMIT 1")->fetchColumn();
    if ($menuJson !== false && $menuJson !== null && $menuJson !== '') {
      $decoded = json_decode($menuJson, true);
      $menuOk = is_array($decoded);
      if (!$menuOk) $menuErr = 'Invalid JSON in menus.items_json';
    } else {
      $menuOk = false;
      $menuErr = 'No header menu found';
    }
  } catch (Throwable $e) { $menuOk = false; $menuErr = $e->getMessage(); }

  try {
    $home = $pdo->query("SELECT COUNT(*) FROM pages WHERE slug='home'")->fetchColumn();
    $homeOk = ((int)$home) > 0;
    if (!$homeOk) $homeErr = "No 'home' page found in pages table.";
  } catch (Throwable $e) { $homeOk = false; $homeErr = $e->getMessage(); }
}

echo '<div class="card"><h2>Content sanity</h2><table>';
row('Header menu JSON', badge($menuOk===true), $menuOk===true ? '' : e($menuErr));
row('Home page (pages.slug=home)', badge($homeOk===true), $homeOk===true ? '' : e($homeErr));
echo '</table></div>';

// 7) Optional: basic data previews
echo '<div class="card"><h2>Quick Data Preview</h2><table>';
try {
  if ($pdoOk) {
    $usersCnt = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $qrCnt = (int)$pdo->query("SELECT COUNT(*) FROM qr_codes")->fetchColumn();
    $visCnt = (int)$pdo->query("SELECT COUNT(*) FROM visits")->fetchColumn();
    row('Users', badge(true, (string)$usersCnt), '');
    row('QR Codes', badge(true, (string)$qrCnt), '');
    row('Visits', badge(true, (string)$visCnt), '');
  } else {
    row('—', badge(false, '—', 'DB not connected'), 'Cannot preview data without DB connection.');
  }
} catch (Throwable $e) {
  row('Preview error', badge(false), e($e->getMessage()));
}
echo '</table></div>';

// 8) Overall
echo '<div class="card"><h2>Overall</h2><table>';
row('System status', $overall ? '<span class="b ok">Healthy</span>' : '<span class="b fail">Issues found</span>',
    $overall ? 'All checks passed.' : 'See red rows above and fix them.');
echo '</table></div>';

?>
<footer>
  This page is read-only. For security, delete <code>healthcheck.php</code> when finished.
</footer>
</div>
</body>
</html>
