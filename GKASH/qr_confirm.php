<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Accept order data posted from payment.php
    $orderId = $_POST['order_id'] ?? ('ORDER'.time());
    $amount  = $_POST['amount'] ?? '0.00';
    $currency = $_POST['currency'] ?? 'MYR';
    $qr_txn = $_POST['qr_txn'] ?? ('QR'.time());

    // copy items to hidden inputs for forwarding
    $items = $_POST['items'] ?? [];
} else {
    die("Invalid access. Please start from checkout. <a href='index.php'>Back to shop</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>QR Payment — Mini Mart</title>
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
    --danger: #dc3545;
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
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    max-width: 600px;
    width: 100%;
    margin: 0 auto;
}

.qr-card {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.qr-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    padding: 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.qr-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
    animation: pulse 3s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.8); opacity: 0.5; }
    50% { transform: scale(1.2); opacity: 0.8; }
    100% { transform: scale(0.8); opacity: 0.5; }
}

.qr-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: inline-block;
    animation: bounce 1s ease;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
    40% {transform: translateY(-15px);}
    60% {transform: translateY(-7px);}
}

.qr-header h1 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.qr-header p {
    opacity: 0.9;
    font-size: 1rem;
}

.qr-body {
    padding: 2rem;
}

.order-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1.2rem;
    background: var(--light);
    border-radius: var(--radius);
    border-left: 4px solid var(--accent);
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-label {
    font-size: 0.8rem;
    color: var(--gray);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.3rem;
}

.info-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark);
}

.qr-display {
    text-align: center;
    padding: 1.5rem;
    margin: 1.5rem 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: var(--radius);
    border: 1px solid #e9ecef;
    position: relative;
    overflow: hidden;
}

.qr-display::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
}

.qr-image {
    max-width: 220px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    margin-bottom: 1rem;
    transition: var(--transition);
    border: 8px solid white;
}

.qr-image:hover {
    transform: scale(1.03);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

.qr-instructions {
    margin-top: 1.5rem;
}

.instructions-list {
    list-style: none;
    margin: 1rem 0;
}

.instructions-list li {
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.5rem;
    background: rgba(249, 168, 38, 0.05);
    border-radius: 6px;
}

.instructions-list li i {
    color: var(--accent);
    font-size: 1.1rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    font-size: 1rem;
    flex: 1;
    min-width: 160px;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: #1e3a24;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(44, 85, 48, 0.3);
}

.btn-secondary {
    background: var(--light);
    color: var(--dark);
    border: 1px solid #ddd;
}

.btn-secondary:hover {
    background: #e9ecef;
    transform: translateY(-2px);
}

.btn-danger {
    background: var(--danger);
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.security-note {
    margin-top: 1.5rem;
    padding: 1rem;
    background: rgba(40, 167, 69, 0.05);
    border-radius: var(--radius);
    border: 1px solid rgba(40, 167, 69, 0.2);
    text-align: center;
    font-size: 0.9rem;
    color: var(--gray);
}

.security-note i {
    color: var(--success);
    margin-right: 5px;
}

.scan-animation {
    position: relative;
    margin: 1rem auto;
    width: 240px;
    height: 4px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
    animation: scan 2s infinite;
    border-radius: 2px;
}

@keyframes scan {
    0% { transform: translateY(-100px); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(100px); opacity: 0; }
}

.wallet-icons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin: 1rem 0;
}

.wallet-icon {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    color: var(--primary);
    font-size: 1.2rem;
}

.countdown {
    font-size: 0.9rem;
    color: var(--gray);
    margin-top: 1rem;
    text-align: center;
}

.countdown span {
    font-weight: bold;
    color: var(--accent);
}

@media (max-width: 768px) {
    .order-info {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        min-width: auto;
    }
    
    .qr-image {
        max-width: 180px;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="qr-card">
        <div class="qr-header">
            <div class="qr-icon">
                <i class="fas fa-qrcode"></i>
            </div>
            <h1>QR Code Payment</h1>
            <p>Scan to complete your payment securely</p>
        </div>
        
        <div class="qr-body">
            <div class="order-info">
                <div class="info-item">
                    <span class="info-label">Order ID</span>
                    <span class="info-value"><?= htmlspecialchars($orderId) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Amount</span>
                    <span class="info-value">RM <?= htmlspecialchars($amount) ?> <?= htmlspecialchars($currency) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Transaction</span>
                    <span class="info-value"><?= htmlspecialchars($qr_txn) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Items</span>
                    <span class="info-value"><?= count($items) ?> item(s)</span>
                </div>
            </div>
            
            <div class="qr-display">
                <img src="images/qr-placeholder.png" alt="QR Code" class="qr-image">
                <div class="scan-animation"></div>
                
                <div class="wallet-icons">
                    <div class="wallet-icon">
                        <i class="fab fa-apple-pay"></i>
                    </div>
                    <div class="wallet-icon">
                        <i class="fab fa-google-pay"></i>
                    </div>
                    <div class="wallet-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="wallet-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                
                <p style="color:#666; margin-top: 1rem;">
                    <i class="fas fa-clock"></i> 
                    <span class="countdown">This QR code expires in <span id="countdown-timer">05:00</span></span>
                </p>
            </div>
            
            <div class="qr-instructions">
                <h3 style="margin-bottom: 1rem; color: var(--primary); text-align: center;">
                    <i class="fas fa-info-circle"></i> How to Pay
                </h3>
                <ul class="instructions-list">
                    <li>
                        <i class="fas fa-camera"></i>
                        <span>Open your mobile banking or e-wallet app</span>
                    </li>
                    <li>
                        <i class="fas fa-qrcode"></i>
                        <span>Tap on 'Scan QR Code' in your app</span>
                    </li>
                    <li>
                        <i class="fas fa-crosshairs"></i>
                        <span>Point your camera at the QR code above</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Confirm the payment amount and complete</span>
                    </li>
                </ul>
            </div>
            
            <form method="POST" action="payment_success.php">
                <input type="hidden" name="method" value="qr">
                <input type="hidden" name="order_id" value="<?= htmlspecialchars($orderId) ?>">
                <input type="hidden" name="amount" value="<?= htmlspecialchars($amount) ?>">
                <input type="hidden" name="currency" value="<?= htmlspecialchars($currency) ?>">
                <input type="hidden" name="qr_txn" value="<?= htmlspecialchars($qr_txn) ?>">
                <?php
                  // forward items
                  foreach($items as $id => $it){
                    $name = htmlspecialchars($it['name'] ?? '');
                    $price = htmlspecialchars($it['price'] ?? '0.00');
                    $qty = (int)($it['qty'] ?? 1);
                    echo '<input type="hidden" name="items['.$id.'][name]" value="'.$name.'">';
                    echo '<input type="hidden" name="items['.$id.'][price]" value="'.$price.'">';
                    echo '<input type="hidden" name="items['.$id.'][qty]" value="'.$qty.'">';
                  }
                ?>
                
                <div class="action-buttons">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-check-circle"></i> Simulate Successful Scan
                    </button>
                    <a href="payment.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Change Payment Method
                    </a>
                    <a href="index.php" class="btn btn-danger">
                        <i class="fas fa-times"></i> Cancel Order
                    </a>
                </div>
            </form>
            
            <div class="security-note">
                <i class="fas fa-shield-alt"></i>
                Your payment is secured with SSL encryption. No sensitive data is stored on our servers.
            </div>
        </div>
    </div>
</div>

<script>
// Countdown timer
function startCountdown() {
    let timeLeft = 300; // 5 minutes in seconds
    const timerElement = document.getElementById('countdown-timer');
    
    const countdown = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 0) {
            clearInterval(countdown);
            timerElement.textContent = "00:00";
            timerElement.style.color = "var(--danger)";
        } else {
            timeLeft--;
        }
    }, 1000);
}

// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    startCountdown();
    
    // Add pulsing effect to QR code
    const qrImage = document.querySelector('.qr-image');
    setInterval(() => {
        qrImage.style.boxShadow = '0 8px 25px rgba(249, 168, 38, 0.4)';
        setTimeout(() => {
            qrImage.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
        }, 1000);
    }, 3000);
    
    // Add success animation when clicking simulate button
    const simulateBtn = document.querySelector('.btn-primary');
    simulateBtn.addEventListener('click', function(e) {
        // Add loading state
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Payment...';
        this.disabled = true;
        
        // Allow form to submit after showing loading state
        setTimeout(() => {
            this.closest('form').submit();
        }, 1500);
        
        e.preventDefault();
    });
});

// Add QR code scanning simulation
function simulateQRScan() {
    const qrDisplay = document.querySelector('.qr-display');
    qrDisplay.style.background = 'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
    qrDisplay.style.borderColor = '#28a745';
    
    // Show success message
    const successMsg = document.createElement('div');
    successMsg.innerHTML = '<i class="fas fa-check-circle" style="color: #28a745; font-size: 2rem; margin: 1rem 0;"></i><p style="color: #155724; font-weight: 600;">QR Code Scanned Successfully!</p>';
    successMsg.style.textAlign = 'center';
    successMsg.style.padding = '1rem';
    
    qrDisplay.appendChild(successMsg);
}
</script>
</body>
</html>