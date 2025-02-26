<div class="panel panel-info">
    <div class="panel-heading">
        <h3 class="panel-title">EC2 IP Address Summary</h3>
    </div>
    <div class="panel-body">
        <table class="table table-bordered">
            <tr>
                <th width="30%">Private IP Address</th>
                <td><code><?= htmlspecialchars($private_ip, ENT_QUOTES, 'UTF-8') ?></code></td>
            </tr>
            <tr>
                <th>Public IP Address</th>
                <td><code><?= isset($public_ip) && $public_ip !== 'N/A' ? htmlspecialchars($public_ip, ENT_QUOTES, 'UTF-8') : "N/A (Subnet is Private or Behind NAT/ALB)" ?></code></td>
            </tr>
        </table>
    </div>
</div>