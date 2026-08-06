<?php
// DEBUG mode (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Already logged in? go to dashboard
if (!empty($_SESSION['user_id'])) {
    header("Location: /dashboard.php");
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailOrUser = trim($_POST['emailOrUser'] ?? '');
    $password    = $_POST['password'] ?? '';

    if ($emailOrUser === '' || $password === '') {
        $errors[] = "Please fill in all fields.";
    } else {
        try {
            // Fetch user by email or username
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
            $stmt->execute([$emailOrUser, $emailOrUser]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Login success
                $_SESSION['user_id'] = $user['id'];
                header("Location: /dashboard.php");
                exit;
            } else {
                $errors[] = "Invalid login credentials.";
            }
        } catch (Throwable $e) {
            $errors[] = "Server error: " . $e->getMessage();
        }
    }
}

function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login - QR Code Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body{margin:0;font-family:'Inter',sans-serif;background:linear-gradient(135deg,#f0f7ff,#ffffff);}
    .auth-wrap{max-width:480px;margin:60px auto;}
    h1{text-align:center;margin-bottom:20px;color:#111}
    .card{background:#fff;padding:28px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.08)}
    .card label{display:block;margin:12px 0 6px;font-weight:600;color:#333}
    .card input{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:8px;font-size:15px}
    .btn{margin-top:18px;width:100%;padding:12px 18px;border-radius:8px;background:#3b82f6;color:#fff;border:0;cursor:pointer;font-size:16px;font-weight:600;transition:.2s}
    .btn:hover{background:#2563eb}
    .alert.error{background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:12px}
    .site-header{background:#fff;border-bottom:1px solid #eee}
    .container{width:90%;max-width:1000px;margin:0 auto;padding:14px 0}
    .logo a{text-decoration:none;font-weight:800;color:#111;font-size:18px}
    nav a{margin-left:16px;text-decoration:none;color:#444;font-weight:500}
    nav a:hover{color:#3b82f6}
    .alt-link{text-align:center;margin-top:14px}
    .alt-link a{color:#3b82f6;text-decoration:none}
    .alt-link a:hover{text-decoration:underline}
  </style>
</head>
<body>
<header class="site-header">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;">
    <div class="logo"><a href="/">QR<span style="color:#3b82f6">Code</span>Solution</a></div>
    <nav><a href="/">Home</a> <a href="/signup.php">Sign Up</a></nav>
  </div>
</header>

<main class="container auth-wrap">
  <h1>Login</h1>
  <?php if ($errors): ?>
    <div class="alert error">
      <ul style="margin:0;padding-left:18px"><?php foreach ($errors as $e) echo "<li>".e($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" class="card" novalidate>
    <label>Username or Email</label>
    <input type="text" name="emailOrUser" required value="<?= e($_POST['emailOrUser'] ?? '') ?>">

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" class="btn">Login</button>
  </form>

  <div class="alt-link">
    Don’t have an account? <a href="/signup.php">Sign up</a>
  </div>
</main>
</body>
</html>
