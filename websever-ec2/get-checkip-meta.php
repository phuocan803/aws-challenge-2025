<?php
require_once __DIR__ . '/aws-helper.php';

$token = get_aws_token();
$private_ip = get_metadata("local-ipv4", $token);
$public_ip = get_metadata("public-ipv4", $token);
?>