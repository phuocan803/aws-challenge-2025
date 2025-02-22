<?php
require_once __DIR__ . '/aws-helper.php';

$token = get_aws_token();

$instance_id = get_metadata("instance-id", $token);
if (empty($instance_id) || $instance_id === "N/A") {
    $cmd_res = shell_exec('ec2-metadata --instance-id 2> /dev/null | cut -d " " -f 2');
    $instance_id = !empty($cmd_res) ? trim($cmd_res) : "i-dev-local";
}

$az = get_metadata("placement/availability-zone", $token);
if (empty($az) || $az === "N/A") {
    $cmd_res = shell_exec('ec2-metadata -z 2> /dev/null | cut -d " " -f 2');
    $az = !empty($cmd_res) ? trim($cmd_res) : "us-east-1a";
}

$private_ip = get_metadata("local-ipv4", $token);
if ($private_ip === "N/A") {
    $private_ip = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
}

$public_ip = get_metadata("public-ipv4", $token);
?>

<table class='table table-bordered table-striped'>
  <thead>
    <tr>
      <th>Meta-Data Attribute</th>
      <th>Value</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Instance ID</strong></td>
      <td><code><?= htmlspecialchars(trim($instance_id), ENT_QUOTES, 'UTF-8') ?></code></td>
    </tr>
    <tr>
      <td><strong>Availability Zone</strong></td>
      <td><code><?= htmlspecialchars(trim($az), ENT_QUOTES, 'UTF-8') ?></code></td>
    </tr>
    <tr>
      <td><strong>Private IPv4</strong></td>
      <td><code><?= htmlspecialchars(trim($private_ip), ENT_QUOTES, 'UTF-8') ?></code></td>
    </tr>
    <tr>
      <td><strong>Public IPv4</strong></td>
      <td><code><?= htmlspecialchars(trim($public_ip), ENT_QUOTES, 'UTF-8') ?></code></td>
    </tr>
  </tbody>
</table>