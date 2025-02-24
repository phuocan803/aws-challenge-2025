<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
require_once __DIR__ . '/aws-helper.php';

$token = get_aws_token();
$instance_id = get_metadata("instance-id", $token);
if (empty($instance_id) || $instance_id === "N/A") {
    $instance_id = gethostname();
}
$private_ip = get_metadata("local-ipv4", $token);
if ($private_ip === "N/A") {
    $private_ip = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
}

// Determine EFS storage mount directory
$efs_dir = '/mnt/efs';
$is_real_efs = is_dir($efs_dir) && is_writable($efs_dir);

if (!$is_real_efs) {
    // Local fallback directory for testing when EFS is not mounted
    $efs_dir = __DIR__ . '/efs_storage';
    if (!file_exists($efs_dir)) {
        @mkdir($efs_dir, 0777, true);
    }
}

$notes_file = $efs_dir . '/shared_notes.txt';
$message = '';
$message_type = 'info';

// Handle Form Submission (Add Note)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_note') {
        $note_content = trim($_POST['note'] ?? '');
        if (!empty($note_content)) {
            $timestamp = date('Y-m-d H:i:s');
            $entry = "[$timestamp] [Server: $instance_id ($private_ip)] " . htmlspecialchars($note_content, ENT_QUOTES, 'UTF-8') . "\n";
            if (@file_put_contents($notes_file, $entry, FILE_APPEND | LOCK_EX) !== false) {
                $message = "Successfully wrote note to EFS shared storage!";
                $message_type = "success";
            } else {
                $message = "Failed to write note to EFS shared storage directory ($efs_dir). Check write permissions.";
                $message_type = "danger";
            }
        }
    } elseif ($_POST['action'] === 'clear_notes') {
        if (file_exists($notes_file)) {
            @unlink($notes_file);
            $message = "EFS shared notes cleared!";
            $message_type = "warning";
        }
    }
}

// Check disk space statistics
$df_output = shell_exec("df -h " . escapeshellarg($efs_dir) . " 2>&1");
?>
<!DOCTYPE html>
<html>

<head>
  <title>AWS Challenge 2025 - EFS Storage</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php include('menu.php'); ?>

        <div class="jumbotron">
          <h2>Elastic File System (EFS) Shared Storage</h2>
          <p class="lead">Test cross-AZ shared file system persistence across Auto Scaling web server instances.</p>
          <hr />

          <?php if (!empty($message)): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible" role="alert">
              <?= $message ?>
            </div>
          <?php endif; ?>

          <!-- EFS Status Panel -->
          <div class="row">
            <div class="col-md-6">
              <div class="panel panel-primary">
                <div class="panel-heading">
                  <h3 class="panel-title">EFS Mount Status</h3>
                </div>
                <div class="panel-body">
                  <table class="table table-bordered">
                    <tr>
                      <th>Mount Target Path</th>
                      <td><code><?= htmlspecialchars($efs_dir) ?></code></td>
                    </tr>
                    <tr>
                      <th>Mount Status</th>
                      <td>
                        <?php if ($is_real_efs): ?>
                          <span class="label label-success">EFS Mounted & Writable</span>
                        <?php else: ?>
                          <span class="label label-warning">Local Simulation Directory</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <tr>
                      <th>Current Server Instance</th>
                      <td><code><?= htmlspecialchars($instance_id) ?></code> (<?= htmlspecialchars($private_ip) ?>)</td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="panel panel-info">
                <div class="panel-heading">
                  <h3 class="panel-title">Disk Space Usage</h3>
                </div>
                <div class="panel-body">
                  <pre><?= htmlspecialchars(trim($df_output ?? 'N/A')) ?></pre>
                </div>
              </div>
            </div>
          </div>

          <!-- Add Shared Note Form -->
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Write Shared Note to EFS</h3>
            </div>
            <div class="panel-body">
              <form method="post" action="efs.php" class="form-inline">
                <input type="hidden" name="action" value="add_note">
                <div class="form-group" style="width: 75%;">
                  <input type="text" name="note" class="form-control" style="width: 100%;" placeholder="Enter message to store on shared EFS storage..." required>
                </div>
                <button type="submit" class="btn btn-primary">Save to EFS</button>
              </form>
            </div>
          </div>

          <!-- Shared Files Content -->
          <div class="panel panel-default">
            <div class="panel-heading clearfix">
              <h3 class="panel-title pull-left" style="padding-top: 7.5px;">EFS Shared Notes (<code>shared_notes.txt</code>)</h3>
              <form method="post" action="efs.php" class="pull-right" style="margin: 0;">
                <input type="hidden" name="action" value="clear_notes">
                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Clear all shared notes?')">Clear Notes</button>
              </form>
            </div>
            <div class="panel-body">
              <?php if (file_exists($notes_file) && filesize($notes_file) > 0): ?>
                <pre style="background: #f8f9fa; max-height: 250px; overflow-y: auto;"><?= htmlspecialchars(file_get_contents($notes_file)) ?></pre>
              <?php else: ?>
                <p class="text-muted">No shared notes stored yet. Enter a note above to test EFS synchronization across EC2 instances.</p>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/scripts.js"></script>
</body>

</html>