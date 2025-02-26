<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AWS Challenge 2025 - UiTiOt Hybrid Cloud</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php include('menu.php'); ?>

        <div class="jumbotron text-center" style="background: #f4f7f6; border-radius: 8px; padding: 40px 20px;">
          <h1>Welcome to UiTiOt AWS Cloud Portal</h1>
          <p class="lead text-muted">
            Hybrid Cloud Infrastructure Demonstration - AWS Cloud Training 2025
          </p>
          <hr style="border-top: 1px solid #ccc; width: 60%; margin: 20px auto;">
          
          <div class="row text-left" style="margin-top: 30px;">
            <div class="col-md-12">
              <h3 class="text-center" style="margin-bottom: 25px; color: #333;">Current System Metadata Overview</h3>
              <?php include('get-index-meta-data.php'); ?>
            </div>
          </div>

          <div class="row text-left" style="margin-top: 30px;">
            <div class="col-sm-6 col-md-4">
              <div class="thumbnail" style="padding: 15px; border-radius: 6px;">
                <div class="caption">
                  <h3>Check IP & Network</h3>
                  <p>Verify public and private IP addresses assigned to this EC2 web instance behind the Application Load Balancer.</p>
                  <p><a href="checkip.php" class="btn btn-primary" role="button">Check IP Details &raquo;</a></p>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-4">
              <div class="thumbnail" style="padding: 15px; border-radius: 6px;">
                <div class="caption">
                  <h3>Auto Scaling Load Test</h3>
                  <p>Simulate high CPU utilization on this EC2 instance to trigger AWS CloudWatch alarms and Auto Scaling Group scaling policies.</p>
                  <p><a href="load.php" class="btn btn-warning" role="button">Run Load Test &raquo;</a></p>
                </div>
              </div>
            </div>

            <div class="col-sm-6 col-md-4">
              <div class="thumbnail" style="padding: 15px; border-radius: 6px;">
                <div class="caption">
                  <h3>Multi-AZ RDS MySQL</h3>
                  <p>Connect and interact with the Amazon RDS Multi-AZ database cluster for high-availability address book data management.</p>
                  <p><a href="rds.php" class="btn btn-success" role="button">Manage RDS Data &raquo;</a></p>
                </div>
              </div>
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