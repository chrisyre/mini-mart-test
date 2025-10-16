<?php
session_start();

// Validate incoming POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_id']) || !isset($_POST['amount']) || !isset($_POST['method']) && !isset($_POST['method'])) {
    // method might be missing if browser disabled JS; fallback to default 'card' if not provided
    // but still ensure order data present
}

// Read posted fields (safe defaults)
$orderId = $_POST['order_id'] ?? 'ORDER' . time();
$amount = $_POST['amount'] ?? '0.00';
$currency = $_POST['currency'] ?? 'MYR';
$method = $_POST['method'] ?? ($_POST['card_number'] ? 'card' : 'ewallet'); // fallback detect

// Gather method-specific friendly info
$methodInfo = '';
switch($method){
    case 'card':
        $cardName = htmlspecialchars($_POST['card_name'] ?? ''); 
        $cardNumber = htmlspecialchars($_POST['card_number'] ?? '');
        // mask card number for display
        $masked = $cardNumber ? str_repeat('*', max(0, strlen($cardNumber)-4)) . substr($cardNumber, -4) : '';
        $methodInfo = "Card: {$cardName} / {$masked}";
        break;
    case 'bank':
        $bank = htmlspecialchars($_POST['bank_name'] ?? 'Bank');
        $methodInfo = "Online Banking: {$bank}";
        break;
    case 'qr':
        $qrTxn = htmlspecialchars($_POST['qr_txn'] ?? 'QR'.time());
        $methodInfo = "QR Payment (txn: {$qrTxn})";
        break;
    case 'ewallet':
    default:
        $wid = htmlspecialchars($_POST['ewallet_id'] ?? 'DemoWallet');
        $methodInfo = "E‑Wallet: {$wid}";
        break;
}

// Copy cart to show purchased items
$cart = $_SESSION['cart'] ?? [];

// Normally you'd record the order to DB here. This is a demo, so we just show confirmation.

// Clear cart
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Payment Successful - Mini Mart</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #2c5530;
    --secondary: #73a580;
    --accent: #f9a826;
    --success: #28a745;
    --light: #f8f9fa;
    --dark: #343a40;
    --gray: #6c757d;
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
    max-width: 800px;
    width: 100%;
    margin: 0 auto;
}

.success-card {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeIn 0.6s ease-out;
}

.success-header {
    background: linear-gradient(135deg, var(--success) 0%, #20c997 100%);
    color: white;
    padding: 2.5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.success-header::before {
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

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    display: inline-block;
    animation: bounce 1s ease;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
    40% {transform: translateY(-20px);}
    60% {transform: translateY(-10px);}
}

.success-header h1 {
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
}

.success-header p {
    font-size: 1.1rem;
    opacity: 0.9;
}

.success-body {
    padding: 2rem;
}

.order-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #eee;
}

.info-card {
    background: var(--light);
    padding: 1.2rem;
    border-radius: var(--radius);
    border-left: 4px solid var(--success);
}

.info-card h3 {
    font-size: 0.9rem;
    color: var(--gray);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-card p {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--dark);
}

.payment-method {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: rgba(40, 167, 69, 0.05);
    border-radius: var(--radius);
    border: 1px solid rgba(40, 167, 69, 0.2);
}

.method-icon {
    font-size: 1.8rem;
    color: var(--success);
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: 50%;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.method-details h3 {
    margin-bottom: 0.3rem;
    color: var(--dark);
}

.method-details p {
    color: var(--gray);
    font-size: 0.9rem;
}

.order-items {
    margin-bottom: 2rem;
}

.order-items h2 {
    margin-bottom: 1rem;
    color: var(--primary);
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--light);
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1.5rem;
}

.items-table th {
    background: var(--light);
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: var(--primary);
}

.items-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
}

.items-table tr:last-child td {
    border-bottom: none;
}

.item-name {
    font-weight: 600;
    color: var(--dark);
}

.item-qty {
    color: var(--gray);
}

.item-price {
    font-weight: 600;
    color: var(--primary);
}

.order-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.2rem;
    background: var(--light);
    border-radius: var(--radius);
    margin-top: 1rem;
    font-size: 1.3rem;
    font-weight: bold;
    color: var(--primary);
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
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    font-size: 1rem;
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

.next-steps {
    margin-top: 2rem;
    padding: 1.5rem;
    background: rgba(249, 168, 38, 0.05);
    border-radius: var(--radius);
    border: 1px solid rgba(249, 168, 38, 0.2);
}

.next-steps h3 {
    color: var(--accent);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.steps-list {
    list-style: none;
}

.steps-list li {
    margin-bottom: 0.8rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.steps-list li i {
    color: var(--accent);
    margin-top: 3px;
}

@media (max-width: 768px) {
    .order-info {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
    }
    
    .items-table {
        display: block;
        overflow-x: auto;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="success-card">
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Payment Successful!</h1>
            <p>Thank you for your purchase at Mini Mart</p>
        </div>
        
        <div class="success-body">
            <div class="order-info">
                <div class="info-card">
                    <h3>Order ID</h3>
                    <p><?= htmlspecialchars($orderId) ?></p>
                </div>
                <div class="info-card">
                    <h3>Total Paid</h3>
                    <p>RM <?= htmlspecialchars($amount) ?> <?= htmlspecialchars($currency) ?></p>
                </div>
            </div>
            
            <div class="payment-method">
                <div class="method-icon">
                    <?php 
                    $methodIcon = 'fa-credit-card';
                    if($method === 'bank') $methodIcon = 'fa-university';
                    if($method === 'qr') $methodIcon = 'fa-qrcode';
                    if($method === 'ewallet') $methodIcon = 'fa-mobile-alt';
                    ?>
                    <i class="fas <?= $methodIcon ?>"></i>
                </div>
                <div class="method-details">
                    <h3><?= htmlspecialchars(ucfirst($method)) ?> Payment</h3>
                    <p><?= htmlspecialchars($methodInfo) ?></p>
                </div>
            </div>
            
            <div class="order-items">
                <h2><i class="fas fa-shopping-bag"></i> Order Summary</h2>
                
                <?php if(!empty($cart)): ?>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart as $it): ?>
                            <tr>
                                <td class="item-name"><?= htmlspecialchars($it['name']) ?></td>
                                <td class="item-qty"><?= (int)$it['qty'] ?></td>
                                <td class="item-price">RM <?= number_format($it['price'],2) ?></td>
                                <td class="item-price">RM <?= number_format($it['price'] * $it['qty'],2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="order-total">
                        <span>Total Amount:</span>
                        <span>RM <?= htmlspecialchars($amount) ?></span>
                    </div>
                <?php else: ?>
                    <p>No items found (cart cleared).</p>
                <?php endif; ?>
            </div>
            
            <div class="next-steps">
                <h3><i class="fas fa-shipping-fast"></i> What's Next?</h3>
                <ul class="steps-list">
                    <li><i class="fas fa-check"></i> Your order has been confirmed and is being processed</li>
                    <li><i class="fas fa-envelope"></i> You will receive an email confirmation shortly</li>
                    <li><i class="fas fa-truck"></i> Your items will be prepared for delivery</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-shopping-cart"></i> Continue Shopping
                </a>
                <a href="javascript:void(0);" class="btn btn-secondary" onclick="printReceipt()">
                    <i class="fas fa-print"></i> Print Receipt
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Print receipt function
function printReceipt() {
    // Create a print-friendly version of the receipt
    const printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt - Mini Mart</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px; 
                    line-height: 1.4;
                }
                .receipt-header { 
                    text-align: center; 
                    margin-bottom: 20px; 
                    border-bottom: 2px solid #333; 
                    padding-bottom: 10px; 
                }
                .receipt-header h1 { 
                    color: #2c5530; 
                    margin: 0; 
                    font-size: 24px;
                }
                .receipt-header p {
                    margin: 5px 0;
                    color: #666;
                }
                .receipt-info { 
                    margin: 15px 0; 
                    padding: 15px;
                    background: #f9f9f9;
                    border-radius: 5px;
                }
                .receipt-info p {
                    margin: 5px 0;
                }
                .receipt-table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin: 15px 0; 
                }
                .receipt-table th, .receipt-table td { 
                    border: 1px solid #ddd; 
                    padding: 10px; 
                    text-align: left; 
                }
                .receipt-table th { 
                    background-color: #f5f5f5; 
                    font-weight: bold;
                }
                .receipt-total { 
                    text-align: right; 
                    font-weight: bold; 
                    font-size: 1.2em; 
                    margin-top: 15px;
                    padding: 10px;
                    background: #f0f0f0;
                    border-radius: 5px;
                }
                .thank-you { 
                    text-align: center; 
                    margin-top: 20px; 
                    font-style: italic;
                    color: #666;
                }
                .payment-method {
                    margin: 10px 0;
                    padding: 10px;
                    background: #e8f5e8;
                    border-radius: 5px;
                }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="receipt-header">
                <h1>Mini Mart</h1>
                <p>Quality Goods & Fresh Bites</p>
                <p>Payment Receipt</p>
            </div>
            
            <div class="receipt-info">
                <p><strong>Order ID:</strong> <?= htmlspecialchars($orderId) ?></p>
                <p><strong>Date:</strong> <?= date('Y-m-d H:i:s') ?></p>
                <div class="payment-method">
                    <p><strong>Payment Method:</strong> <?= htmlspecialchars(ucfirst($method)) ?></p>
                    <p><strong>Payment Details:</strong> <?= htmlspecialchars($methodInfo) ?></p>
                </div>
            </div>
            
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart as $it): ?>
                    <tr>
                        <td><?= htmlspecialchars($it['name']) ?></td>
                        <td><?= (int)$it['qty'] ?></td>
                        <td>RM <?= number_format($it['price'], 2) ?></td>
                        <td>RM <?= number_format($it['price'] * $it['qty'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="receipt-total">
                <p>Total Amount: RM <?= htmlspecialchars($amount) ?></p>
            </div>
            
            <div class="thank-you">
                <p>Thank you for your purchase!</p>
                <p>Mini Mart - Quality Goods & Fresh Bites</p>
                <p>For inquiries, please contact customer service</p>
            </div>
        </body>
        </html>
    `;
    
    // Open print window
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    // Wait for content to load then print
    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.focus();
            printWindow.print();
            // Optional: close window after printing
            // printWindow.close();
        }, 500);
    };
}

// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate table rows
    const tableRows = document.querySelectorAll('.items-table tbody tr');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateX(0)';
        }, index * 100);
    });
    
    // Add confetti effect on load
    setTimeout(() => {
        createConfetti();
    }, 1000);
});

// Simple confetti effect
function createConfetti() {
    const colors = ['#2c5530', '#73a580', '#f9a826', '#28a745', '#0a84ff'];
    const confettiCount = 50;
    
    for (let i = 0; i < confettiCount; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.cssText = `
            position: fixed;
            width: 10px;
            height: 10px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            top: -10px;
            left: ${Math.random() * 100}vw;
            border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
            opacity: ${Math.random() * 0.5 + 0.5};
            animation: confetti-fall ${Math.random() * 3 + 2}s linear forwards;
            z-index: 1000;
        `;
        
        document.body.appendChild(confetti);
        
        // Remove confetti after animation
        setTimeout(() => {
            confetti.remove();
        }, 5000);
    }
    
    // Add confetti animation to styles
    if (!document.querySelector('#confetti-styles')) {
        const style = document.createElement('style');
        style.id = 'confetti-styles';
        style.textContent = `
            @keyframes confetti-fall {
                0% { transform: translateY(0) rotate(0deg); }
                100% { transform: translateY(100vh) rotate(${Math.random() * 360}deg); }
            }
        `;
        document.head.appendChild(style);
    }
}
</script>
</body>
</html>