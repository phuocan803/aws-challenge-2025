<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-default" role="navigation">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php" style="padding: 10px 15px;">
        <img height="30" src="img/uitiot.png" alt="UiTiOt Logo" style="display: inline-block; vertical-align: middle;">
      </a>
    </div>

    <div class="collapse navbar-collapse" id="main-navbar-collapse">
      <ul class="nav navbar-nav">
        <li class="<?= ($current_page == 'index.php' || $current_page == '') ? 'active' : '' ?>">
          <a href="index.php">Home</a>
        </li>
        <li class="<?= ($current_page == 'checkip.php') ? 'active' : '' ?>">
          <a href="checkip.php">Check IP</a>
        </li>
        <li class="<?= ($current_page == 'ec2.php') ? 'active' : '' ?>">
          <a href="ec2.php">EC2 Metadata</a>
        </li>
        <li class="<?= ($current_page == 'load.php') ? 'active' : '' ?>">
          <a href="load.php">Load Test</a>
        </li>
        <li class="<?= ($current_page == 'rds.php') ? 'active' : '' ?>">
          <a href="rds.php">RDS Database</a>
        </li>
        <li class="<?= ($current_page == 'efs.php') ? 'active' : '' ?>">
          <a href="efs.php">EFS Storage</a>
        </li>
      </ul>
    </div>
  </div>
</nav>