<?php
echo "<pre>";
echo "Current directory: " . __DIR__ . "\n\n";

echo "Files in phpqrcode/: \n";
$path = __DIR__ . "/phpqrcode";
if(is_dir($path)){
    foreach(scandir($path) as $f){
        echo " - $f\n";
    }
} else {
    echo "phpqrcode/ FOLDER NOT FOUND!\n";
}

echo "\nFull path phpqrcode/qrlib.php exists? ";
$lib = $path . "/qrlib.php";
echo file_exists($lib) ? "YES" : "NO";
