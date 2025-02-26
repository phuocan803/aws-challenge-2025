<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AWS Challenge 2025 - RDS Database</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php include('menu.php'); ?>

        <div class="jumbotron">
          <?php
          include 'rds.conf.php';

          if (isset($_GET['reconfig']) || empty($RDS_URL)) {
            include 'rds-config.php';
          } else {
            include 'rds-read-data.php';
          }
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