<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
$orgStmt = $pdo->prepare("SELECT id FROM orgs WHERE user_id=? LIMIT 1");
$orgStmt->execute([$user['id']]);
$org = $orgStmt->fetch(PDO::FETCH_ASSOC);

if (!$org) {
    die("No organization found.");
}

$qStmt = $pdo->prepare("SELECT * FROM qr_codes WHERE org_id=?");
$qStmt->execute([$org['id']]);
$qrs = $qStmt->fetchAll(PDO::FETCH_ASSOC);

if (!$qrs) {
    die("No QR codes found.");
}

// Create temporary ZIP file
$zipName = "qr_codes_" . date("Ymd_His") . ".zip";
$zipPath = sys_get_temp_dir() . "/" . $zipName;
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
    die("Could not create ZIP file.");
}

foreach ($qrs as $qr) {
    $shortUrl = $BASE_URL . "/r/" . urlencode($qr['short_id']);
    $qrImgUrl = "https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=" . urlencode($shortUrl);

    $imgData = file_get_contents($qrImgUrl);
    if ($imgData) {
        $fileName = "qr_" . $qr['id'] . ".png";
        $zip->addFromString($fileName, $imgData);
    }
}

$zip->close();

// Send ZIP for download
header("Content-Type: application/zip");
header("Content-Disposition: attachment; filename=" . basename($zipName));
header("Content-Length: " . filesize($zipPath));
readfile($zipPath);
unlink($zipPath); // Clean up
exit;
?>
