<?php
require 'config.php';
session_start();

$total = $_POST['total'] ?? 0;
$orderId = "ORDER" . time();

// Save order in DB (pending)
$stmt = $mysqli->prepare("INSERT INTO orders (order_id, total, status) VALUES (?, ?, 'PENDING')");
$stmt->bind_param("sd", $orderId, $total);
$stmt->execute();

// Generate signature
$raw = GKASH_MERCHANT_ID . $orderId . $total . "MYR" . GKASH_SECRET_KEY;
$signature = hash('sha256', $raw);
?>
<!DOCTYPE html>
<html>
<head><title>Redirecting to GKash</title></head>
<body onload="document.forms[0].submit()">
  <p>Redirecting to GKash...</p>
  <form method="POST" action="<?= GKASH_SANDBOX_URL ?>">
    <input type="hidden" name="merchant_id" value="<?= GKASH_MERCHANT_ID ?>">
    <input type="hidden" name="order_id" value="<?= $orderId ?>">
    <input type="hidden" name="amount" value="<?= $total ?>">
    <input type="hidden" name="currency" value="MYR">
    <input type="hidden" name="callback_url" value="<?= GKASH_CALLBACK_URL ?>">
    <input type="hidden" name="signature" value="<?= $signature ?>">
  </form>
</body>
</html>
