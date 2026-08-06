<?php
require_once __DIR__ . "/auth.php";
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    die("Unauthorized");
}

$dir = __DIR__ . "/zip_jobs";
$files = scandir($dir);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage ZIP Files</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2 class="mb-4">📦 Manage ZIP Files</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

<!-- Delete All ZIPs -->
<a href="delete_old_zips.php?all=1" 
   class="btn btn-danger mb-4"
   onclick="return confirm('Are you sure you want to delete ALL ZIP files?');">
   🗑 Delete All ZIP Files
</a>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Filename</th>
                    <th>Size</th>
                    <th>Created</th>
                    <th>Download</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $count = 0;

            foreach ($files as $f):
                if ($f == "." || $f == "..") continue;
                $path = "$dir/$f";

                if (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === "zip"):
                    $count++;
            ?>
                <tr>
                    <td><?= htmlspecialchars($f) ?></td>
                    <td><?= round(filesize($path)/1024, 2) ?> KB</td>
                    <td><?= date("Y-m-d H:i:s", filemtime($path)) ?></td>
                    <td>
                        <a href="zip_jobs/<?= urlencode($f) ?>" class="btn btn-sm btn-primary" download>
                            ⬇ Download
                        </a>
                    </td>
                    <td>
                        <a href="delete_zip.php?file=<?= urlencode($f) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this file?');">
                            🗑 Delete
                        </a>
                    </td>
                </tr>
            <?php
                endif;
            endforeach;

            if ($count === 0):
            ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">No ZIP files found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
