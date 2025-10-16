<?php
// GKash will send payment status here
$status   = $_POST['status'] ?? "FAILED";
$order_id = $_POST['order_id'] ?? "";
$amount   = $_POST['amount'] ?? "0.00";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Result</title>
    <style>
        body { font-family:Arial, sans-serif; text-align:center; padding:50px; background:#f9fafb; }
        .box { background:white; padding:30px; border-radius:12px; box-shadow:0 3px 6px rgba(0,0,0,0.1); display:inline-block; }
        .success { color:green; }
        .fail { color:red; }
    </style>
</head>
<body>
    <div class="box">
        <h2 class="<?= $status=='SUCCESS'?'success':'fail' ?>">
            Payment <?= $status ?>
        </h2>
        <p>Order ID: <?= $order_id ?></p>
        <p>Amount: RM <?= $amount ?></p>
    </div>
</body>
</html>
