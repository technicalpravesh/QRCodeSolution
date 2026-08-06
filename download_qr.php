<?php
require_once __DIR__ . "/config.php";   // for $BASE_URL and DB
require_once __DIR__ . "/auth.php";     // ensure logged in
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit("❌ Invalid QR ID");
}

// Fetch QR record
$stmt = $pdo->prepare("SELECT short_id FROM qr_codes WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$qr = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$qr) {
    http_response_code(404);
    exit("❌ QR not found");
}

$shortUrl = $BASE_URL . "/r/" . urlencode($qr['short_id']);
$qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=800x800&data=" . urlencode($shortUrl);

// Fetch QR image safely
$qrImage = @file_get_contents($qrApiUrl);
if ($qrImage === false) {
    http_response_code(500);
    exit("⚠️ Failed to generate QR image");
}

// Send as downloadable PNG
$filename = "qr_" . preg_replace('/[^a-zA-Z0-9_-]/', '_', $qr['short_id']) . ".png";
header("Content-Type: image/png; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Length: " . strlen($qrImage));

echo $qrImage;
exit;
