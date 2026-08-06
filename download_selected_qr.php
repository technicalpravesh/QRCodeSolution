<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/utils.php";
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['qr_ids'])) {
    die("No QR codes selected.");
}

$qr_ids = array_map('intval', $_POST['qr_ids']);

$job_id = time() . "_" . rand(1000,9999);
$job_file = __DIR__ . "/zip_jobs/$job_id.json";

if (!is_dir(__DIR__ . "/zip_jobs")) {
    mkdir(__DIR__ . "/zip_jobs", 0777, true);
}

file_put_contents($job_file, json_encode([
    "qr_ids" => $qr_ids,
    "completed" => 0,
    "total" => count($qr_ids),
    "status" => "working",
    "zip" => null,
    "log" => [
        "[" . date("H:i:s") . "] Job created"
    ]
], JSON_PRETTY_PRINT));

?>
<script>
location.href = "zip_status.php?job=<?= $job_id ?>";
</script>
