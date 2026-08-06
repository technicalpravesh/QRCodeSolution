<?php
$job = $_GET['job'] ?? null;
if (!$job) die(json_encode(["error" => "Invalid job"]));

$job_file = __DIR__ . "/zip_jobs/$job.json";
if (!file_exists($job_file)) die(json_encode(["error" => "Job not found"]));

$data = json_decode(file_get_contents($job_file), true);

// Calculate progress safely
$total = max(1, $data['total'] ?? 1);
$done = $data['done'] ?? 0;

$percent = floor(($done / $total) * 100);

$message = $data['status'] === "done"
    ? "ZIP Ready! Downloading..."
    : "Processing QR " . $done . " of " . $total;

echo json_encode([
    "status" => $data['status'],
    "percent" => $percent,
    "done" => $done,
    "total" => $total,
    "zip" => $data['zip'] ?? null,
    "message" => $message
]);
