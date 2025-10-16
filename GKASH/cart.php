<?php
require 'config.php';
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $_SESSION['cart'][] = $id;
}

$cartItems = [];
$total = 0;
if ($_SESSION['cart']) {
    $ids = implode(',', $_SESSION['cart']);
    $result = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $total += $row['price'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Cart</title>
</head>
<body>
  <h2>Your Cart</h2>
  <?php if ($cartItems): ?>
    <ul>
      <?php foreach ($cartItems as $item): ?>
        <li><?= $item['name'] ?> - RM<?= $item['price'] ?></li>
      <?php endforeach; ?>
    </ul>
    <p><b>Total: RM<?= $total ?></b></p>
    <form method="POST" action="checkout.php">
      <input type="hidden" name="total" value="<?= $total ?>">
      <button type="submit">Checkout with GKash</button>
    </form>
  <?php else: ?>
    <p>No items in cart.</p>
  <?php endif; ?>
  <a href="index.php">Continue Shopping</a>
</body>
</html>
