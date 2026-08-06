<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
// === CONFIG ===
$DB_HOST = "localhost";
$DB_NAME = "u425262217_qrcodes_db";    // <- change
$DB_USER = "u425262217_qrcodes_user";    // <- change
$DB_PASS = "Pra@2592";    // <- change

$APP_NAME = "QR Code Solution";
$BASE_URL = "https://qrcodesolution.com";

// === DB + Session ===
try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}
if (session_status() === PHP_SESSION_NONE) session_start();
