<?php
require_once __DIR__ . "/auth.php";
require_login();

if (current_user()['role'] !== 'admin') {
    die("Unauthorized");
}

if (!isset($_GET['file'])) die("Missing file");

$file = basename($_GET['file']);
$path = __DIR__ . "/zip_jobs/$file";

if (is_file($path)) {
    unlink($path);
}

header("Location: manage_zips.php?deleted=1");
exit;
