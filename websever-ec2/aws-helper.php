<?php
/**
 * AWS EC2 Metadata Service Helper (IMDSv2)
 */

if (!function_exists('get_aws_token')) {
    function get_aws_token() {
        $token_url = "http://169.254.169.254/latest/api/token";
        $ch = curl_init($token_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["X-aws-ec2-metadata-token-ttl-seconds: 21600"]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        $token = curl_exec($ch);
        curl_close($ch);
        return $token;
    }
}

if (!function_exists('get_metadata')) {
    function get_metadata($path, $token = null) {
        if ($token === null) {
            $token = get_aws_token();
        }
        $url = "http://169.254.169.254/latest/meta-data/$path";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["X-aws-ec2-metadata-token: $token"]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        $result = curl_exec($ch);
        curl_close($ch);
        return ($result !== false && !empty($result)) ? $result : "N/A";
    }
}
?>
