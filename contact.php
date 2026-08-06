<?php
require_once __DIR__ . "/config.php";

// Handle form submission
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $mobile && $email && $message) {
        $whatsapp_number = "918057161687"; // your WhatsApp number
        $text = "📩 New Contact Message:%0A"
              . "👤 Name: " . urlencode($name) . "%0A"
              . "📱 Mobile: " . urlencode($mobile) . "%0A"
              . "📧 Email: " . urlencode($email) . "%0A"
              . "💬 Message: " . urlencode($message);
        header("Location: https://wa.me/$whatsapp_number?text=$text");
        exit;
    } else {
        $error = "⚠️ Please fill in all fields.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us - QR Code Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family:'Segoe UI', sans-serif;
      background:#f9fafb;
      color:#333;
    }
    header.site-header {
      background:#fff;
      border-bottom:1px solid #ddd;
      padding:1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .logo a {
      text-decoration:none;
      font-weight:bold;
      font-size:1.4rem;
      color:#111;
    }
    nav ul {
      list-style:none;
      margin:0;
      padding:0;
      display:flex;
      gap:1rem;
      flex-wrap:wrap;
    }
    nav a {
      text-decoration:none;
      color:#333;
      font-weight:500;
      padding:0.4rem 0.8rem;
      border-radius:5px;
      transition:0.2s;
    }
    nav a:hover, nav a.active {
      background:#3b82f6;
      color:#fff !important;
    }
    .hero {
      padding:3rem 0;
      text-align:center;
      background:linear-gradient(135deg,#6366f1,#3b82f6);
      color:#fff;
    }
    .hero h1 {
      font-size:2.3rem;
      margin-bottom:1rem;
    }
    .contact-section {
      padding:3rem 0;
    }
    .contact-card, .info-box {
      background:#fff;
      border-radius:8px;
      padding:2rem;
      box-shadow:0 3px 10px rgba(0,0,0,0.1);
    }
    .info-item {
      margin-bottom:1rem;
    }
    .info-item h6 {
      font-weight:bold;
      margin-bottom:.3rem;
    }
    .whatsapp-btn {
      background:#25d366;
      color:#fff;
      padding:.7rem 1.2rem;
      border-radius:6px;
      display:inline-block;
      text-decoration:none;
    }
    footer.site-footer {
      background:#111;
      color:#aaa;
      padding:2rem 0;
      margin-top:3rem;
    }
    footer a {
      color:#ccc;
      text-decoration:none;
      margin-right:1rem;
    }
    footer a:hover {
      color:#fff;
    }
  </style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
  <div class="container d-flex justify-content-between align-items-center flex-wrap">
    <div class="logo"><a href="index.php">QR<span style="color:#3b82f6">Code</span>Solution</a></div>
    <nav>
      <ul class="d-flex align-items-center">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="pricing.php">Pricing</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="contact.php" class="active">Contact Us</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <h1>Contact Us</h1>
    <p>We’d love to hear from you. Fill out the form or reach us directly.</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <!-- Left: Form -->
      <div class="col-md-7">
        <div class="contact-card h-100">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mobile</label>
              <input type="tel" name="mobile" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send via WhatsApp</button>
          </form>
        </div>
      </div>

      <!-- Right: Info -->
      <div class="col-md-5">
        <div class="info-box h-100">
          <div class="info-item">
            <h6>Address</h6>
            <p>123 Business Street, New Delhi, India</p>
          </div>
          <div class="info-item">
            <h6>Phone</h6>
            <p>+91 8057161687</p>
          </div>
          <div class="info-item">
            <h6>Email</h6>
            <p>support@qrcodesolution.com</p>
          </div>
          <div class="mt-4">
            <a href="https://wa.me/918057161687" target="_blank" class="whatsapp-btn">
              💬 Chat on WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="container d-flex justify-content-between align-items-center flex-wrap">
    <div>© <?= date('Y') ?> QR Code Solution</div>
    <div>
      <a href="index.php">Home</a>
      <a href="pricing.php">Pricing</a>
      <a href="login.php">Login</a>
      <a href="contact.php" class="active">Contact</a>
    </div>
  </div>
</footer>

</body>
</html>
