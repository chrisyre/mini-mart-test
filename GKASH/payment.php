<?php
session_start();
require 'config.php';

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    die("Cart is empty. <a href='index.php'>Back to shop</a>");
}

// Calculate total
$amount = 0;
foreach($_SESSION['cart'] as $item){
    $amount += $item['price']*$item['qty'];
}
$amount = number_format($amount,2,'.','');

// Generate order ID
$orderId = 'ORDER'.time();
$currency = 'MYR';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Secure Payment - Mini Mart</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #2c5530;
    --secondary: #73a580;
    --accent: #f9a826;
    --light: #f8f9fa;
    --dark: #343a40;
    --gray: #6c757d;
    --success: #28a745;
    --shadow: 0 4px 12px rgba(0,0,0,0.1);
    --radius: 12px;
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: var(--dark);
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 25px;
}

.panel {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.payment-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    padding: 1.5rem;
    text-align: center;
}

.payment-header h1 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.payment-header p {
    opacity: 0.9;
}

.order-summary {
    padding: 1.5rem;
}

.order-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
}

.order-id {
    font-weight: 600;
    color: var(--primary);
}

.order-amount {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary);
}

.item-list {
    margin-bottom: 1.5rem;
}

.item {
    display: flex;
    justify-content: space-between;
    padding: 0.8rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.item-name {
    color: var(--dark);
}

.item-qty {
    color: var(--gray);
    font-size: 0.9rem;
}

.item-price {
    font-weight: 600;
}

.methods {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 16px;
}

.method {
    background: var(--light);
    border-radius: 10px;
    padding: 1rem;
    border: 2px solid transparent;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    position: relative;
}

.method:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

.method.selected {
    border-color: var(--accent);
    background: rgba(249, 168, 38, 0.05);
    box-shadow: 0 6px 18px rgba(249, 168, 38, 0.15);
}

.method-icon {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: var(--primary);
}

.method h3 {
    margin: 0;
    font-size: 16px;
    color: var(--dark);
}

.method p {
    margin: 0;
    color: var(--gray);
    font-size: 13px;
}

.method small {
    color: var(--gray);
}

.method-details {
    margin-top: 18px;
    padding: 1.5rem;
    border-radius: 8px;
    background: var(--light);
    border: 1px solid #eee;
    transition: var(--transition);
}

.hidden {
    display: none;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--dark);
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    transition: var(--transition);
}

.form-control:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 0 2px rgba(115, 165, 128, 0.2);
    outline: none;
}

.qr-preview {
    text-align: center;
    padding: 1rem;
}

.qr-preview img {
    max-width: 220px;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

.btn {
    display: inline-block;
    width: 100%;
    padding: 14px 20px;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    transition: var(--transition);
    text-align: center;
    margin-top: 1rem;
}

.btn:hover {
    background: #e59400;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(249, 168, 38, 0.3);
}

.security-badges {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}

.badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    color: var(--gray);
    font-size: 0.8rem;
}

.badge i {
    font-size: 1.2rem;
    color: var(--success);
}

.cart-summary {
    padding: 1.5rem;
}

.cart-summary h2 {
    margin-bottom: 1rem;
    color: var(--primary);
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--light);
}

.cart-item {
    display: flex;
    gap: 12px;
    padding: 1rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.cart-item-image {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-item-details {
    flex: 1;
}

.cart-item-name {
    font-weight: 600;
    margin-bottom: 0.3rem;
}

.cart-item-meta {
    color: var(--gray);
    font-size: 0.9rem;
}

.cart-total {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 2px solid #eee;
    display: flex;
    justify-content: space-between;
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--primary);
}

.back-link {
    display: inline-block;
    margin-top: 1rem;
    color: var(--secondary);
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
}

.back-link:hover {
    color: var(--primary);
}

/* Debug styles */
.debug-info {
    background: #f8d7da;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border-left: 4px solid #dc3545;
    display: none;
}

.debug-info.show {
    display: block;
}

@media (max-width: 768px) {
    .container {
        grid-template-columns: 1fr;
    }
    
    .methods {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>
<!-- Debug Info -->
<div id="debugInfo" class="debug-info">
    <strong>Debug Info:</strong>
    <div id="debugContent"></div>
</div>

<div class="container">
    <div class="panel">
        <div class="payment-header">
            <h1><i class="fas fa-lock"></i> Secure Payment</h1>
            <p>Complete your purchase with confidence</p>
        </div>
        
        <div class="order-summary">
            <div class="order-info">
                <div>
                    <div class="order-id">Order #<?= htmlspecialchars($orderId) ?></div>
                    <div style="color:#555; font-size:0.9rem;">Items: <?= array_sum(array_column($_SESSION['cart'],'qty')) ?></div>
                </div>
                <div style="text-align:right">
                    <div class="order-amount">RM <?= $amount ?></div>
                    <div style="font-size:0.9rem;color:#777;"><?= $currency ?></div>
                </div>
            </div>

            <div class="item-list">
                <?php foreach($_SESSION['cart'] as $id => $item): ?>
                <div class="item">
                    <div>
                        <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="item-qty">Qty: <?= $item['qty'] ?></div>
                    </div>
                    <div class="item-price">RM <?= number_format($item['price'] * $item['qty'], 2) ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- FIXED: Added hidden method field and removed duplicate creation in JS -->
            <form id="payForm" method="POST" action="payment_success.php">
                <input type="hidden" name="order_id" value="<?= htmlspecialchars($orderId) ?>">
                <input type="hidden" name="amount" value="<?= $amount ?>">
                <input type="hidden" name="currency" value="<?= $currency ?>">
                <input type="hidden" name="method" id="methodField" value="card"> <!-- Added fixed hidden field -->

                <h3 style="margin-bottom: 1rem;">Select Payment Method</h3>

                <div class="methods">
                    <label class="method" id="m-card">
                        <input type="radio" name="method_radio" value="card" checked style="display:none"> <!-- Changed name to avoid conflict -->
                        <div class="method-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div>
                            <h3>Debit / Credit Card</h3>
                            <p>Visa, MasterCard, Debit</p>
                        </div>
                    </label>

                    <label class="method" id="m-bank">
                        <input type="radio" name="method_radio" value="bank" style="display:none"> <!-- Changed name to avoid conflict -->
                        <div class="method-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <h3>Online Banking</h3>
                            <p>Internet banking (FPX)</p>
                        </div>
                    </label>

                    <label class="method" id="m-qr">
                        <input type="radio" name="method_radio" value="qr" style="display:none"> <!-- Changed name to avoid conflict -->
                        <div class="method-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div>
                            <h3>QR Payment</h3>
                            <p>Scan to pay instantly</p>
                        </div>
                    </label>

                    <label class="method" id="m-ewallet">
                        <input type="radio" name="method_radio" value="ewallet" style="display:none"> <!-- Changed name to avoid conflict -->
                        <div class="method-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div>
                            <h3>E‑Wallet</h3>
                            <p>Quick digital payment</p>
                        </div>
                    </label>
                </div>

                <!-- Card details -->
                <div id="details-card" class="method-details">
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" id="card_name" name="card_name" class="form-control" placeholder="Name as shown on card">
                    </div>
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" class="form-control" placeholder="4111 1111 1111 1111">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group">
                            <label for="expiry">Expiry Date</label>
                            <input type="text" id="expiry" name="expiry" class="form-control" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" class="form-control" placeholder="123">
                        </div>
                    </div>
                </div>

                <!-- Bank details -->
                <div id="details-bank" class="method-details hidden">
                    <div class="form-group">
                        <label for="bank_name">Select Your Bank</label>
                        <select id="bank_name" name="bank_name" class="form-control">
                            <option>Maybank</option>
                            <option>CIMB</option>
                            <option>Public Bank</option>
                            <option>RHB</option>
                            <option>Hong Leong Bank</option>
                            <option>AmBank</option>
                        </select>
                    </div>
                    <div style="font-size:13px;color:#555; padding: 10px; background: #f8f9fa; border-radius: 6px;">
                        <i class="fas fa-info-circle"></i> You will be redirected to your bank's secure login page.
                    </div>
                </div>

                <!-- QR details -->
                <div id="details-qr" class="method-details hidden">
                    <div class="qr-preview">
                        <img src="images/qr-placeholder.png" alt="QR Code">
                        <p style="color:#555;margin-top:10px;">Scan this QR code with your phone wallet app to pay RM <?= $amount ?>.</p>
                    </div>
                    <input type="hidden" name="qr_txn" value="QR<?= time() ?>">
                    <div style="font-size:13px;color:#555;margin-top:8px; text-align: center;">
                        <i class="fas fa-mobile-alt"></i> Click Confirm & Pay to proceed with QR payment simulation.
                    </div>
                </div>

                <!-- Ewallet -->
                <div id="details-ewallet" class="method-details hidden">
                    <div class="form-group">
                        <label for="ewallet_id">Wallet ID / Phone Number</label>
                        <input type="text" id="ewallet_id" name="ewallet_id" class="form-control" placeholder="e.g. 012-345 6789 or user@wallet">
                    </div>
                    <div style="font-size:13px;color:#555; padding: 10px; background: #f8f9fa; border-radius: 6px;">
                        <i class="fas fa-bolt"></i> Instant payment confirmation (demo)
                    </div>
                </div>

                <!-- Hidden items -->
                <?php foreach($_SESSION['cart'] as $id => $it): ?>
                    <input type="hidden" name="items[<?= $id ?>][name]" value="<?= htmlspecialchars($it['name']) ?>">
                    <input type="hidden" name="items[<?= $id ?>][price]" value="<?= number_format($it['price'],2,'.','') ?>">
                    <input type="hidden" name="items[<?= $id ?>][qty]" value="<?= (int)$it['qty'] ?>">
                <?php endforeach; ?>

                <button type="submit" id="confirmBtn" class="btn">
                    <i class="fas fa-lock"></i> Confirm & Pay RM <?= $amount ?>
                </button>
                
                <div class="security-badges">
                    <div class="badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-lock"></i>
                        <span>Encrypted</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-user-shield"></i>
                        <span>Protected</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="panel">
        <div class="cart-summary">
            <h2><i class="fas fa-shopping-bag"></i> Order Summary</h2>
            
            <?php foreach($_SESSION['cart'] as $id => $item): ?>
            <div class="cart-item">
                <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-image">
                <div class="cart-item-details">
                    <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="cart-item-meta">Quantity: <?= $item['qty'] ?></div>
                    <div class="cart-item-meta">RM <?= number_format($item['price'], 2) ?> each</div>
                </div>
                <div style="font-weight: bold; color: var(--primary);">
                    RM <?= number_format($item['price'] * $item['qty'], 2) ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="cart-total">
                <span>Total:</span>
                <span>RM <?= $amount ?></span>
            </div>
            
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Shopping
            </a>
        </div>
    </div>
</div>

<script>
  // Method select UI - FIXED VERSION
  const methodEls = document.querySelectorAll('.method');
  const panels = {
    card: document.getElementById('details-card'),
    bank: document.getElementById('details-bank'),
    qr: document.getElementById('details-qr'),
    ewallet: document.getElementById('details-ewallet')
  };
  const form = document.getElementById('payForm');
  const methodField = document.getElementById('methodField'); // Get the fixed hidden field
  const debugInfo = document.getElementById('debugInfo');
  const debugContent = document.getElementById('debugContent');

  function selectMethod(key){
    console.log('Selecting method:', key);
    
    // Update UI
    methodEls.forEach(el => el.classList.remove('selected'));
    document.getElementById('m-'+key).classList.add('selected');
    
    // Show/hide panels
    for(const k in panels){ 
        panels[k].classList.add('hidden'); 
    }
    panels[key].classList.remove('hidden');
    
    // Update form action and method value
    form.action = (key === 'qr') ? 'qr_confirm.php' : 'payment_success.php';
    methodField.value = key; // Update the fixed hidden field
    
    // Debug info
    debugInfo.classList.add('show');
    debugContent.innerHTML = `
        Selected Method: ${key}<br>
        Form Action: ${form.action}<br>
        Method Field Value: ${methodField.value}
    `;
  }

  // clickable labels
  methodEls.forEach(el => {
    el.addEventListener('click', () => {
      const input = el.querySelector('input[type=radio]');
      input.checked = true;
      const key = input.value;
      selectMethod(key);
    });
  });

  // Form submission handler
  form.addEventListener('submit', function(e) {
    console.log('Form submitting to:', this.action);
    console.log('Method value:', methodField.value);
    
    const btn = document.getElementById('confirmBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    btn.disabled = true;
    
    // Allow form to submit normally
    return true;
  });

  // init
  selectMethod('card');
</script>
</body>
</html>