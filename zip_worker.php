<?php
// -------------------------------
// Hostinger-safe script settings
// -------------------------------
ignore_user_abort(true);
set_time_limit(0);
ini_set("max_execution_time", 0);
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

// -------------------------------
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/utils.php";
require_once __DIR__ . "/phpqrcode/qrlib.php";

// -------------------------------
$job_id = $_GET['job'] ?? ($argv[1] ?? null);
if (!$job_id) exit("NO JOB ID");

// Path to job JSON
$job_file = __DIR__ . "/zip_jobs/$job_id.json";
if (!file_exists($job_file)) exit("NO JOB FILE");

// Load job
$job = json_decode(file_get_contents($job_file), true);
if (!is_array($job)) exit("INVALID JOB FILE");

// Safe atomic writer
function save_job($job, $file) {
    $tmp = $file . ".tmp";
    file_put_contents($tmp, json_encode($job, JSON_PRETTY_PRINT));
    rename($tmp, $file);
}

// Start job status
$qr_ids = $job["qr_ids"];
$total  = count($qr_ids);

$job["status"]    = "working";
$job["progress"]  = 0;
$job["completed"] = 0;
$job["eta"]       = null;
$job["zip"]       = null;
save_job($job, $job_file);

// Ensure ZIP directory exists
$zipDir = __DIR__ . "/zip_jobs";
if (!is_dir($zipDir)) mkdir($zipDir, 0777, true);

// Load QR details from DB
$placeholders = implode(",", array_fill(0, $total, "?"));
$stmt = $pdo->prepare("SELECT * FROM qr_codes WHERE id IN ($placeholders)");
$stmt->execute($qr_ids);
$qrs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare ZIP
$zip_name = "qr_zip_" . $job_id . ".zip";
$zip_path = "$zipDir/$zip_name";

$zip = new ZipArchive();
$zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

// Temp folder for PNG files
$tmpDir = "$zipDir/tmp_$job_id";
if (!is_dir($tmpDir)) mkdir($tmpDir, 0777, true);

$completed = 0;
$start = microtime(true);

// -------------------------------
// Generate each QR and add to ZIP
// -------------------------------
foreach ($qrs as $qr) {

    $completed++;

    // Calculate progress
    $progress = intval(($completed / $total) * 100);

    // ETA calculation
    $elapsed = microtime(true) - $start;
    $eta = max(0, intval(($elapsed / $completed) * ($total - $completed)));

    // Update job status
    $job["progress"]  = $progress;
    $job["completed"] = $completed;
    $job["eta"]       = $eta;
    $job["log"][]     = "[" . date("H:i:s") . "] Generating QR: " . $qr["short_id"];
    save_job($job, $job_file);

    // Build URL
    $url = $BASE_URL . "/r/" . $qr["short_id"];

    // File path
    $filename = $qr["short_id"] . ".png";
    $filepath = "$tmpDir/$filename";

    // Generate 300px QR
    QRcode::png($url, $filepath, QR_ECLEVEL_L, 6);

    // Add to ZIP
    $zip->addFile($filepath, $filename);
}

// Close ZIP file
$zip->close();

// Cleanup temp images
foreach (glob("$tmpDir/*") as $file) unlink($file);
rmdir($tmpDir);

// Finalize job
$job["status"]    = "done";
$job["progress"]  = 100;
$job["completed"] = $total;
$job["eta"]       = 0;
$job["zip"]       = $zip_name;
$job["log"][]     = "[" . date("H:i:s") . "] ZIP completed!";
save_job($job, $job_file);

echo "OK";
?>
