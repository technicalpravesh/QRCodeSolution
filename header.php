<?php
// header.php
if (!isset($page_title)) $page_title = "QR Code Solution";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body {font-family:'Segoe UI',sans-serif; background:#f9fafb; color:#333;}
    header.site-header {background:#fff; border-bottom:1px solid #ddd; padding:1rem 0;}
    .logo a {text-decoration:none; font-weight:bold; font-size:1.4rem; color:#111;}
    nav ul {list-style:none; margin:0; padding:0; display:flex; gap:1rem;}
    nav a {text-decoration:none; color:#333; font-weight:500;}
    .btn-whatsapp {
      background:#25d366; color:#fff; padding:.7rem 1rem; border-radius:50px; display:flex; align-items:center; gap:.5rem; text-decoration:none;
      font-weight:bold; box-shadow:0 4px 6px rgba(0,0,0,0.2);
    }
    .btn-whatsapp:hover {transform:scale(1.1); transition:0.2s;}
  </style>
</head>
<body>

<header class="site-header">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="logo"><a href="/index.php">QR<span style="color:#3b82f6">Code</span>Solution</a></div>
    <nav>
      <ul class="d-flex align-items-center">
        <li><a href="/index.php">Home</a></li>
        <li><a href="/dashboard.php">Dashboard</a></li>
        <li><a href="/pricing.php">Pricing</a></li>
        <li><a href="/login.php">Login</a></li>
        <li><a href="/contact.php" class="btn btn-primary btn-sm text-white">Contact Us</a></li>
      </ul>
    </nav>
  </div>
</header>
