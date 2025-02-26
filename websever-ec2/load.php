<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AWS Challenge 2025 - CPU Load Test</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php include('menu.php'); ?>
        <div class="jumbotron">
          <h2>Auto Scaling Group CPU Stress Generator</h2>
          <p class="lead">Triggers synthetic CPU load to test CloudWatch alarm metric thresholds and EC2 Auto Scaling scale-out events.</p>
          <hr />

          <?php include('put-cpu-load.php'); ?>
          <br />
          <?php include('get-cpu-load.php'); ?>
        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/scripts.js"></script>
</body>

</html>