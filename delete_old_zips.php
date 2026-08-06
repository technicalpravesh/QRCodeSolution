<?php
require_once __DIR__ . "/auth.php";
require_login();

if (current_user()['role'] !== 'admin') {
    die("Unauthorized");
}

$dir = __DIR__ . "/zip_jobs";
$files = scandir($dir);

$deleted = 0;

foreach ($files as $f) {
    if ($f === "." || $f === "..") continue;

    $path = "$dir/$f";

    if (is_file($path)) {
        unlink($path);
        $deleted++;
    }
}

header("Location: manage_zips.php?deleted_all=$deleted");
exit;
