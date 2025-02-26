<?php
// Customer information / Address book interface for testing RDS integration
include('rds.conf.php');

$mode = $_REQUEST['mode'] ?? '';
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
$lastname = trim($_REQUEST['lastname'] ?? '');
$firstname = trim($_REQUEST['firstname'] ?? '');
$phone = trim($_REQUEST['phone'] ?? '');
$email = trim($_REQUEST['email'] ?? '');

$connect = @mysqli_connect($RDS_URL, $RDS_user, $RDS_pwd, $RDS_DB);

if (!$connect) {
    echo "<div class='alert alert-danger'>Failed to connect to RDS Database: <strong>" . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8') . "</strong></div>";
    echo "<p><a href='rds.php?reconfig=1' class='btn btn-warning'>Reconfigure RDS Connection</a></p>";
    return;
}

// Escaped values for database execution
$esc_lastname = mysqli_real_escape_string($connect, $lastname);
$esc_firstname = mysqli_real_escape_string($connect, $firstname);
$esc_phone = mysqli_real_escape_string($connect, $phone);
$esc_email = mysqli_real_escape_string($connect, $email);

if ($mode == "added") {
    if (!empty($lastname) && !empty($firstname)) {
        mysqli_query($connect, "INSERT INTO address (lastname, firstname, phone, email) VALUES ('$esc_lastname', '$esc_firstname', '$esc_phone', '$esc_email')");
        echo "<div class='alert alert-success'>Contact added successfully!</div>";
    }
}

if ($mode == "edited") {
    if ($id > 0) {
        mysqli_query($connect, "UPDATE address SET lastname = '$esc_lastname', firstname = '$esc_firstname', phone = '$esc_phone', email = '$esc_email' WHERE id = $id");
        echo "<div class='alert alert-success'>Contact updated successfully!</div>";
    }
}

if ($mode == "remove") {
    if ($id > 0) {
        mysqli_query($connect, "DELETE FROM address WHERE id = $id");
        echo "<div class='alert alert-warning'>Contact deleted successfully!</div>";
    }
}
?>

<div class="clearfix" style="margin-bottom: 20px;">
  <h2 class="pull-left" style="margin-top: 0;">RDS Customer Contacts</h2>
  <div class="pull-right">
    <?php if ($mode != "add" && $mode != "edit"): ?>
      <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>?mode=add" class="btn btn-primary">+ Add New Contact</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($mode == "add"): ?>
  <div class="panel panel-primary">
    <div class="panel-heading">
      <h3 class="panel-title">Add New Contact</h3>
    </div>
    <div class="panel-body">
      <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post" class="form-horizontal">
        <input type="hidden" name="mode" value="added">
        <div class="form-group">
          <label class="col-sm-2 control-label">First Name</label>
          <div class="col-sm-10">
            <input type="text" name="firstname" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Last Name</label>
          <div class="col-sm-10">
            <input type="text" name="lastname" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Phone</label>
          <div class="col-sm-10">
            <input type="text" name="phone" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Email</label>
          <div class="col-sm-10">
            <input type="email" name="email" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <div class="col-sm-offset-2 col-sm-10">
            <button type="submit" class="btn btn-success">Save Contact</button>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-default">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php if ($mode == "edit"): 
  $edit_res = mysqli_query($connect, "SELECT * FROM address WHERE id = $id");
  $edit_info = mysqli_fetch_assoc($edit_res);
  if ($edit_info):
?>
  <div class="panel panel-info">
    <div class="panel-heading">
      <h3 class="panel-title">Edit Contact</h3>
    </div>
    <div class="panel-body">
      <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post" class="form-horizontal">
        <input type="hidden" name="mode" value="edited">
        <input type="hidden" name="id" value="<?= (int)$edit_info['id'] ?>">
        <div class="form-group">
          <label class="col-sm-2 control-label">First Name</label>
          <div class="col-sm-10">
            <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($edit_info['firstname'], ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Last Name</label>
          <div class="col-sm-10">
            <input type="text" name="lastname" class="form-control" value="<?= htmlspecialchars($edit_info['lastname'], ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Phone</label>
          <div class="col-sm-10">
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($edit_info['phone'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label">Email</label>
          <div class="col-sm-10">
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($edit_info['email'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>
        <div class="form-group">
          <div class="col-sm-offset-2 col-sm-10">
            <button type="submit" class="btn btn-primary">Update Contact</button>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-default">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php endif; endif; ?>

<!-- Contacts List Table -->
<table class="table table-bordered table-striped table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th width="150">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $data = mysqli_query($connect, "SELECT * FROM address ORDER BY id ASC");
    if ($data && mysqli_num_rows($data) > 0) {
      while ($info = mysqli_fetch_assoc($data)) {
        echo "<tr>";
        echo "<td>" . (int)$info['id'] . "</td>";
        echo "<td>" . htmlspecialchars($info['firstname'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($info['lastname'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($info['phone'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td><a href='mailto:" . htmlspecialchars($info['email'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($info['email'], ENT_QUOTES, 'UTF-8') . "</a></td>";
        echo "<td>";
        echo "<a href='" . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . "?id=" . (int)$info['id'] . "&mode=edit' class='btn btn-xs btn-info'>Edit</a> ";
        echo "<a href='" . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . "?id=" . (int)$info['id'] . "&mode=remove' class='btn btn-xs btn-danger' onclick='return confirm(\"Are you sure you want to delete this contact?\")'>Delete</a>";
        echo "</td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='6' class='text-center text-muted'>No contacts found in RDS database address table.</td></tr>";
    }
    mysqli_close($connect);
    ?>
  </tbody>
</table>