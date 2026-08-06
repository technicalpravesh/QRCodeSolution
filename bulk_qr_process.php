<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/utils.php";

require_login();
$user = current_user();

// Ensure organization exists
$orgStmt = $pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1");
$orgStmt->execute([$user['id']]);
$org = $orgStmt->fetch(PDO::FETCH_ASSOC);
if (!$org) {
    $pdo->prepare("INSERT INTO orgs (user_id,name,plan_code) VALUES (?,?,?)")
        ->execute([$user['id'], 'Default Org', 'free']);
    $org = ['id' => $pdo->lastInsertId(), 'name' => 'Default Org'];
}

// Helper function: Get or create project by name
function get_or_create_project($pdo, $org_id, $project_name) {
    $project_name = trim($project_name);
    if (!$project_name) return null; // No project

    $stmt = $pdo->prepare("SELECT id FROM projects WHERE org_id=? AND name=? LIMIT 1");
    $stmt->execute([$org_id, $project_name]);
    $proj = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($proj) return $proj['id'];

    // Create new project
    $stmt = $pdo->prepare("INSERT INTO projects (org_id, name) VALUES (?, ?)");
    $stmt->execute([$org_id, $project_name]);
    return $pdo->lastInsertId();
}

// Helper function: Generate unique short ID
function generate_unique_short($pdo, $custom = null) {
    $short_id = $custom ?: bin2hex(random_bytes(3));
    $check = $pdo->prepare("SELECT COUNT(*) FROM qr_codes WHERE short_id=?");
    while (true) {
        $check->execute([$short_id]);
        if ($check->fetchColumn() == 0) break;
        $short_id = bin2hex(random_bytes(3));
    }
    return $short_id;
}

$created = 0;

// === CSV Upload Handling ===
if (!empty($_FILES['csv_file']['tmp_name'])) {
    $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
    if ($file) {
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 2) continue; // skip invalid rows
            [$type, $destination, $project_name, $custom] = $row + [null, null, null, null];

            if ($type && $destination) {
                $project_id = get_or_create_project($pdo, $org['id'], $project_name);
                $short_id = generate_unique_short($pdo, $custom);

                $stmt = $pdo->prepare("INSERT INTO qr_codes (org_id, project_id, type, destination_url, short_id) VALUES (?,?,?,?,?)");
                $stmt->execute([
                    $org['id'],
                    $project_id,
                    $type,
                    $destination,
                    $short_id
                ]);
                $created++;
            }
        }
        fclose($file);
    }
}

// === Manual Form Handling ===
if (!empty($_POST['type'])) {
    $types = $_POST['type'];
    $destinations = $_POST['destination'];
    $projects = $_POST['project'];
    $customs = $_POST['custom'];

    foreach ($types as $i => $type) {
        $destination = trim($destinations[$i] ?? '');
        $project_name = trim($projects[$i] ?? '');
        $custom = trim($customs[$i] ?? '');

        if ($type && $destination) {
            $project_id = get_or_create_project($pdo, $org['id'], $project_name);
            $short_id = generate_unique_short($pdo, $custom);

            $stmt = $pdo->prepare("INSERT INTO qr_codes (org_id, project_id, type, destination_url, short_id) VALUES (?,?,?,?,?)");
            $stmt->execute([
                $org['id'],
                $project_id,
                $type,
                $destination,
                $short_id
            ]);
            $created++;
        }
    }
}

// Redirect back to dashboard with success count
header("Location: dashboard.php?bulk_success=" . $created);
exit;
?>
