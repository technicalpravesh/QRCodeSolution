<?php
// redirect.php — handles short QR redirects
require_once __DIR__ . "/config.php";

$path = trim($_SERVER['REQUEST_URI'], '/');
$slug = basename($path); // e.g. "abc123" from /r/abc123

if ($slug === '' || $slug === 'redirect.php') {
    http_response_code(404);
    echo "Not Found";
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT destination_url FROM qr_codes WHERE short_id=? OR custom_short=? LIMIT 1");
    $stmt->execute([$slug, $slug]);
    $url = $stmt->fetchColumn();

    if ($url) {
        // log visit
        $pdo->prepare("INSERT INTO visits (qr_id, ip, user_agent, created_at)
                       SELECT id, ?, ?, NOW() FROM qr_codes WHERE short_id=? OR custom_short=? LIMIT 1")
            ->execute([$_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'] ?? '', $slug, $slug]);

        header("Location: $url", true, 302);
        exit;
    } else {
        http_response_code(404);
        echo "QR not found";
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo "Server error: " . htmlspecialchars($e->getMessage());
}
