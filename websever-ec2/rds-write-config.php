<!DOCTYPE html>
<html>

<head>
  <title>AWS Challenge 2025 - RDS Configuration</title>
  <meta http-equiv="refresh" content="10;URL=rds.php" />
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php include('menu.php'); ?>

        <div class="jumbotron">
          <h2>Database Configuration Result</h2>
          <hr />

          <?php
          $ep = trim($_POST['endpoint'] ?? '');
          $ep = str_replace(":3306", "", $ep);
          $db = trim($_POST['database'] ?? '');
          $un = trim($_POST['username'] ?? '');
          $pw = trim($_POST['password'] ?? '');

          $sql_file = file_exists(__DIR__ . '/sql/customer-information-uitiot.sql')
              ? 'sql/customer-information-uitiot.sql'
              : 'sql/addressbook.sql';

          $connect = @mysqli_connect($ep, $un, $pw);
          if (!$connect) {
            echo "<div class='alert alert-danger'>Unable to Establish Connection to Database Host: <i>" . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8') . "</i></div>";
          } else {
            $dbconnect = @mysqli_select_db($connect, $db);
            if (!$dbconnect) {
              echo "<div class='alert alert-danger'>Unable to Select Database '$db': <i>" . htmlspecialchars(mysqli_error($connect), ENT_QUOTES, 'UTF-8') . "</i></div>";
            } else {
              $sql_full_path = __DIR__ . '/' . $sql_file;
              if (file_exists($sql_full_path)) {
                $sql_contents = file_get_contents($sql_full_path);
                if (mysqli_multi_query($connect, $sql_contents)) {
                  do {
                    if ($result = mysqli_store_result($connect)) {
                      mysqli_free_result($result);
                    }
                  } while (mysqli_more_results($connect) && mysqli_next_result($connect));
                  echo "<div class='alert alert-success'>Database tables initialized successfully using <code>$sql_file</code>!</div>";
                } else {
                  echo "<div class='alert alert-warning'>Executed database schema import with warnings: " . htmlspecialchars(mysqli_error($connect), ENT_QUOTES, 'UTF-8') . "</div>";
                }
              }

              echo "<div class='alert alert-info'>Writing configuration to <code>rds.conf.php</code>...</div>";

              $rds_conf_file = __DIR__ . '/rds.conf.php';
              $handle = @fopen($rds_conf_file, 'w');
              if ($handle) {
                $data = "<?php \$RDS_URL='" . addslashes($ep) . "'; \$RDS_DB='" . addslashes($db) . "'; \$RDS_user='" . addslashes($un) . "'; \$RDS_pwd='" . addslashes($pw) . "'; ?>";
                fwrite($handle, $data);
                fclose($handle);
                echo "<div class='alert alert-success'>Configuration saved successfully!</div>";
              } else {
                echo "<div class='alert alert-danger'>Failed to write to <code>rds.conf.php</code>. Please check file write permissions!</div>";
              }
            }
            mysqli_close($connect);
          }

          echo "<br /><p><i>Redirecting to <a href='rds.php'>RDS Page</a> in 10 seconds (or click the link directly).</i></p>";
          ?>

        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/scripts.js"></script>
</body>

</html>