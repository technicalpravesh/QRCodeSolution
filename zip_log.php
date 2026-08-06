<?php
$job = $_GET['job'] ?? null;
if (!$job) { echo json_encode(["error"=>"no job"]); exit; }
$file = __DIR__ . "/zip_jobs/$job.json";
if (!file_exists($file)) { echo json_encode(["error"=>"not found"]); exit; }
header("Content-Type: application/json");
echo file_get_contents($file);
?>
