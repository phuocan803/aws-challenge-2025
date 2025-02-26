<div class="panel panel-primary">
  <div class="panel-heading">
    <h3 class="panel-title">Configure Amazon RDS Database Connection</h3>
  </div>
  <div class="panel-body">
    <p class="text-muted">Enter your Amazon RDS MySQL endpoint, database name, and master credentials to establish connectivity.</p>
    <form name="input" action="rds-write-config.php" method="post" class="form-horizontal">
      <div class="form-group">
        <label for="endpoint" class="col-sm-2 control-label">RDS Endpoint</label>
        <div class="col-sm-10">
          <input type="text" class="form-control" id="endpoint" name="endpoint" placeholder="e.g. lab-db.xxxxxx.us-east-1.rds.amazonaws.com" required>
        </div>
      </div>

      <div class="form-group">
        <label for="database" class="col-sm-2 control-label">Database Name</label>
        <div class="col-sm-10">
          <input type="text" class="form-control" id="database" name="database" placeholder="e.g. lab" required>
        </div>
      </div>

      <div class="form-group">
        <label for="username" class="col-sm-2 control-label">Master Username</label>
        <div class="col-sm-10">
          <input type="text" class="form-control" id="username" name="username" placeholder="e.g. main" required>
        </div>
      </div>

      <div class="form-group">
        <label for="password" class="col-sm-2 control-label">Master Password</label>
        <div class="col-sm-10">
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
      </div>

      <div class="form-group">
        <div class="col-sm-offset-2 col-sm-10">
          <button type="submit" class="btn btn-primary">Connect & Initialize Schema</button>
        </div>
      </div>
    </form>
  </div>
</div>
