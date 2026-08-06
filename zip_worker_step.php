<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/utils.php";

/* Load FULL phpqrcode library */
require_once __DIR__ . "/phpqrcode/qrlib.php";
require_once __DIR__ . "/phpqrcode/qrconfig.php";
require_once __DIR__ . "/phpqrcode/qrtools.php";
require_once __DIR__ . "/phpqrcode/qrinput.php";
require_once __DIR__ . "/phpqrcode/qrspec.php";
require_once __DIR__ . "/phpqrcode/qrmask.php";
require_once __DIR__ . "/phpqrcode/qrencode.php";
require_once __DIR__ . "/phpqrcode/qrrscode.php";
require_once __DIR__ . "/phpqrcode/qrimage.php";
require_once __DIR__ . "/phpqrcode/qrbitstream.php";

$job_id = $_GET['job'] ?? null;
if (!$job_id) exit(json_encode(["error" => "NO JOB"]));

$job_file = __DIR__ . "/zip_jobs/$job_id.json";
if (!file_exists($job_file)) exit(json_encode(["error" => "NO JOB FILE"]));

$job = json_decode(file_get_contents($job_file), true);

$total = $job["total"];
$completed = $job["completed"];

// Already done?
if ($completed >= $total && $job["status"] === "done"){
    echo json_encode($job);
    exit;
}

// Next QR ID
$qr_id = $job["qr_ids"][$completed];

// Fetch QR
$stmt = $pdo->prepare("SELECT * FROM qr_codes WHERE id=? LIMIT 1");
$stmt->execute([$qr_id]);
$qr = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$qr){
    $job["completed"]++;
    $job["log"][] = "[".date("H:i:s")."] ERROR: QR $qr_id not found";
    file_put_contents($job_file, json_encode($job, JSON_PRETTY_PRINT));
    echo json_encode($job);
    exit;
}

// Paths
$zipDir = __DIR__ . "/zip_jobs";
$tmp = "$zipDir/tmp_$job_id";
if (!is_dir($tmp)) mkdir($tmp, 0777, true);

$short = $qr["short_id"];
$url = $BASE_URL . "/r/" . $short;

$file = "$tmp/$short.png";

// Generate QR (official library)
QRcode::png($url, $file, QR_ECLEVEL_M, 8, 2);

$job["log"][] = "[".date("H:i:s")."] Generated $short.png";

// Add to ZIP
$zip_path = "$zipDir/qr_zip_$job_id.zip";
$zip = new ZipArchive();
$zip->open($zip_path, ZipArchive::CREATE);
$zip->addFile($file, "$short.png");
$zip->close();

// Update status
$job["completed"]++;
$job["progress"] = intval(($job["completed"] / $total) * 100);

// Finish?
if ($job["completed"] >= $total){
    $job["status"] = "done";
    $job["zip"] = "qr_zip_$job_id.zip";
    $job["log"][] = "[".date("H:i:s")."] ZIP completed!";
}

file_put_contents($job_file, json_encode($job, JSON_PRETTY_PRINT));

echo json_encode($job);
