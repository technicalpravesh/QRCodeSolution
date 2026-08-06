<?php
$page_title = "Bulk QR Upload - QR Code Solution";
include "header.php";

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/utils.php";
require_login();

$user = current_user();
?>

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold mb-0">Bulk QR Code Upload</h2>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-sm btn-outline-secondary" href="dashboard.php">🏠 Dashboard</a>
      <a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- CSV Upload -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="fw-semibold mb-3">Upload via CSV</h4>
          <p class="text-muted small">CSV format: <code>type,destination,project,custom</code></p>
          <form action="bulk_qr_process.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <input type="file" name="csv_file" class="form-control" required>
            </div>
            <button class="btn btn-primary">Upload & Generate</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Manual Bulk Entry -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="fw-semibold mb-3">Add Manually</h4>
          <form action="bulk_qr_process.php" method="post">
            <div id="manualForms">
              <div class="row g-3 mb-3">
                <div class="col-md-3">
                  <label class="form-label">Type</label>
                  <select class="form-select" name="type[]">
                    <option value="url">URL</option>
                    <option value="email">Email</option>
                    <option value="phone">Phone</option>
                    <option value="sms">SMS</option>
                    <option value="text">Text</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Destination</label>
                  <input type="text" class="form-control" name="destination[]" placeholder="https://...">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Project</label>
                  <input type="text" class="form-control" name="project[]" placeholder="Project name">
                </div>
                <div class="col-md-2">
                  <label class="form-label">Custom</label>
                  <input type="text" class="form-control" name="custom[]" placeholder="short-id">
                </div>
              </div>
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addRow()">+ Add Another</button>
            <button class="btn btn-success mt-3">Generate QRs</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function addRow() {
  const form = document.getElementById('manualForms');
  form.insertAdjacentHTML('beforeend', `
    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <select class="form-select" name="type[]">
          <option value="url">URL</option>
          <option value="email">Email</option>
          <option value="phone">Phone</option>
          <option value="sms">SMS</option>
          <option value="text">Text</option>
        </select>
      </div>
      <div class="col-md-4">
        <input type="text" class="form-control" name="destination[]" placeholder="https://...">
      </div>
      <div class="col-md-3">
        <input type="text" class="form-control" name="project[]" placeholder="Project name">
      </div>
      <div class="col-md-2">
        <input type="text" class="form-control" name="custom[]" placeholder="short-id">
      </div>
    </div>
  `);
}
</script>

<?php include "footer.php"; ?>
