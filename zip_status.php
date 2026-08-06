<?php
$job = $_GET['job'] ?? null;
if (!$job) die("Invalid job");

$job_file = __DIR__ . "/zip_jobs/$job.json";
if (!file_exists($job_file)) die("Job not found");

$data = json_decode(file_get_contents($job_file), true);
?>
<!DOCTYPE html>
<html>
<head>
<title>Preparing ZIP — Job <?= htmlspecialchars($job) ?></title>
<style>
.bar { width:320px;height:28px;background:#ddd;border-radius:6px; }
.fill { height:100%;width:0%;background:#4caf50;border-radius:6px;transition:width .3s; }
.logbox { background:#fafafa;border:1px solid #ddd;padding:10px;height:180px;overflow-y:auto;font-family:monospace;white-space:pre-wrap; }
</style>
</head>
<body>

<h2>Preparing ZIP — Job: <?= htmlspecialchars($job) ?></h2>

<div class="bar"><div id="fill" class="fill"></div></div>
<p id="status">Loading...</p>

<h3>Worker Log</h3>
<div id="log" class="logbox"></div>

<script>
let job = "<?= $job ?>";

function update(){
    fetch("zip_worker_step.php?job=" + job)
    .then(r => r.json())
    .then(d => {

        // Fill bar
        document.getElementById("fill").style.width = d.progress + "%";
        document.getElementById("status").innerHTML =
            d.progress + "% — " + d.completed + " / " + d.total;

        // Log
        document.getElementById("log").innerHTML = d.log.join("\n");

        if(d.status === "done"){
            document.getElementById("status").innerHTML = "Complete!";
            location.href = "zip_jobs/" + d.zip;
        } else {
            setTimeout(update, 500);
        }
    });
}

update();
</script>

</body>
</html>
