<?php
session_start();
require 'config.php';

// Example products with more details
$products = [
    1 => ["name"=>"Premium Coffee","price"=>8.50,"image"=>"images/coffee.jpg","description"=>"Rich, aromatic coffee beans sourced from Colombia"],
    2 => ["name"=>"Artisan Tea","price"=>6.00,"image"=>"images/tea.jpg","description"=>"Hand-picked tea leaves with delicate floral notes"],
    3 => ["name"=>"Gourmet Cookies","price"=>12.00,"image"=>"images/cookies.jpg","description"=>"Buttery cookies with premium chocolate chunks"],
    4 => ["name"=>"Fresh Croissant","price"=>4.50,"image"=>"images/croissant.jpg","description"=>"Flaky, buttery croissants baked fresh daily"],
    5 => ["name"=>"Organic Juice","price"=>5.50,"image"=>"images/juice.jpg","description"=>"Cold-pressed organic juice with no added sugars"],
    6 => ["name"=>"Specialty Sandwich","price"=>9.75,"image"=>"images/sandwich.jpg","description"=>"Artisan bread with premium fillings"]
];

// Add to cart
if(isset($_POST['add'])){
    $id = (int)$_POST['id'];
    $qty = max(1,(int)$_POST['qty']);
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if(!isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id] = [
            'name'=>$products[$id]['name'],
            'price'=>$products[$id]['price'],
            'qty'=>$qty,
            'image'=>$products[$id]['image']
        ];
    } else {
        $_SESSION['cart'][$id]['qty'] += $qty;
    }
    header("Location:index.php");
    exit;
}

// Remove from cart
if(isset($_POST['remove'])){
    $id = (int)$_POST['id'];
    unset($_SESSION['cart'][$id]);
    header("Location:index.php");
    exit;
}

// Update quantity
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $qty = max(0,(int)$_POST['qty']);
    if($qty == 0){
        unset($_SESSION['cart'][$id]);
    } else {
        $_SESSION['cart'][$id]['qty'] = $qty;
    }
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mini Mart - Quality Goods & Fresh Bites</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #2c5530;
    --secondary: #73a580;
    --accent: #f9a826;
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
}

header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    padding: 1.5rem 0;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.header-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo i {
    font-size: 2rem;
    color: var(--accent);
}

.logo h1 {
    font-size: 1.8rem;
    font-weight: 700;
}

.tagline {
    font-size: 1rem;
    opacity: 0.9;
    margin-top: 5px;
}

.cart-icon {
    position: relative;
    font-size: 1.5rem;
    color: white;
    cursor: pointer;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--accent);
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
}

.container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 20px;
}

.section-title {
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 10px;
}

.section-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: var(--accent);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 3rem;
}

.product-card {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    position: relative;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.15);
}

.product-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--accent);
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    z-index: 1;
}

.product-image {
    height: 200px;
    width: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-content {
    padding: 1.5rem;
}

.product-title {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: var(--primary);
}

.product-description {
    color: var(--gray);
    font-size: 0.9rem;
    margin-bottom: 1rem;
    height: 40px;
    overflow: hidden;
}

.product-price {
    font-size: 1.3rem;
    font-weight: bold;
    color: var(--primary);
    margin-bottom: 1rem;
}

.product-form {
    display: flex;
    gap: 10px;
    align-items: center;
}

.quantity-input {
    width: 70px;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    text-align: center;
}

.add-btn {
    background: var(--primary);
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    transition: var(--transition);
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.add-btn:hover {
    background: var(--secondary);
}

.cart-section {
    background: white;
    border-radius: var(--radius);
    padding: 2rem;
    box-shadow: var(--shadow);
    margin-bottom: 2rem;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1.5rem;
}

.cart-table th {
    background: var(--light);
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: var(--primary);
}

.cart-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
}

.cart-item-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-item-details {
    display: flex;
    align-items: center;
    gap: 15px;
}

.cart-item-name {
    font-weight: 600;
    color: var(--primary);
}

.cart-quantity-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.update-btn {
    background: var(--secondary);
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.8rem;
}

.remove-btn {
    background: #e74c3c;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 5px;
}

.remove-btn:hover {
    background: #c0392b;
}

.cart-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-top: 2px solid #eee;
    margin-top: 1rem;
}

.total-label {
    font-size: 1.2rem;
    font-weight: 600;
}

.total-amount {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary);
}

.checkout-btn {
    background: var(--accent);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
    float: right;
}

.checkout-btn:hover {
    background: #e59400;
    transform: translateY(-2px);
}

.empty-cart {
    text-align: center;
    padding: 3rem;
    color: var(--gray);
}

.empty-cart i {
    font-size: 4rem;
    margin-bottom: 1rem;
    color: #ddd;
}

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 3rem 0;
}

.feature {
    background: white;
    padding: 1.5rem;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.feature:hover {
    transform: translateY(-5px);
}

.feature i {
    font-size: 2.5rem;
    color: var(--secondary);
    margin-bottom: 1rem;
}

.feature h3 {
    margin-bottom: 0.5rem;
    color: var(--primary);
}

.feature p {
    color: var(--gray);
    font-size: 0.9rem;
}

footer {
    background: var(--dark);
    color: white;
    text-align: center;
    padding: 2rem 0;
    margin-top: 3rem;
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
    
    .cart-table {
        display: block;
        overflow-x: auto;
    }
    
    .header-content {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .cart-item-details {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
</head>
<body>
<header>
    <div class="header-content">
        <div class="logo">
            <i class="fas fa-store"></i>
            <div>
                <h1>Mini Mart</h1>
                <div class="tagline">Quality Goods & Fresh Bites</div>
            </div>
        </div>
        <div class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <div class="cart-count">
                <?php 
                    $cartCount = 0;
                    if(!empty($_SESSION['cart'])) {
                        foreach($_SESSION['cart'] as $item) {
                            $cartCount += $item['qty'];
                        }
                    }
                    echo $cartCount;
                ?>
            </div>
        </div>
    </div>
</header>

<div class="container">
    <div class="features">
        <div class="feature">
            <i class="fas fa-shipping-fast"></i>
            <h3>Fast Delivery</h3>
            <p>Get your orders delivered quickly to your doorstep</p>
        </div>
        <div class="feature">
            <i class="fas fa-award"></i>
            <h3>Premium Quality</h3>
            <p>We source only the finest ingredients for our products</p>
        </div>
        <div class="feature">
            <i class="fas fa-hand-holding-usd"></i>
            <h3>Best Prices</h3>
            <p>Quality products at competitive prices</p>
        </div>
    </div>

    <h2 class="section-title">Our Products</h2>
    <div class="products-grid">
        <?php foreach($products as $id=>$p): ?>
        <div class="product-card">
            <div class="product-badge">Popular</div>
            <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>" class="product-image">
            <div class="product-content">
                <h3 class="product-title"><?= $p['name'] ?></h3>
                <p class="product-description"><?= $p['description'] ?></p>
                <div class="product-price">RM <?= number_format($p['price'],2) ?></div>
                <form method="POST" class="product-form">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="number" name="qty" value="1" min="1" class="quantity-input">
                    <button type="submit" name="add" class="add-btn">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-section">
        <h2 class="section-title">Your Shopping Cart</h2>
        <?php if(!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $grandTotal=0; foreach($_SESSION['cart'] as $id=>$item): ?>
                <?php $total = $item['price']*$item['qty']; $grandTotal += $total; ?>
                <tr>
                    <td>
                        <div class="cart-item-details">
                            <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="cart-item-image">
                            <div class="cart-item-name"><?= $item['name'] ?></div>
                        </div>
                    </td>
                    <td>RM <?= number_format($item['price'],2) ?></td>
                    <td>
                        <form method="POST" class="cart-quantity-form">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="number" name="qty" value="<?= $item['qty'] ?>" min="0" class="quantity-input">
                            <button type="submit" name="update" class="update-btn">Update</button>
                        </form>
                    </td>
                    <td>RM <?= number_format($total,2) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button type="submit" name="remove" class="remove-btn">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="cart-total">
            <div class="total-label">Grand Total:</div>
            <div class="total-amount">RM <?= number_format($grandTotal,2) ?></div>
        </div>
        <form method="POST" action="payment.php">
            <input type="hidden" name="amount" value="<?= $grandTotal ?>">
            <button class="checkout-btn" type="submit">
                <i class="fas fa-credit-card"></i> Checkout with GKash
            </button>
        </form>
        <?php else: ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty</h3>
            <p>Add some products to your cart to get started</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>&copy; <?= date('Y') ?> Mini Mart. All rights reserved.</p>
</footer>

<script>
// Simple animation for cart count
document.addEventListener('DOMContentLoaded', function() {
    const cartCount = document.querySelector('.cart-count');
    if(cartCount) {
        cartCount.style.transform = 'scale(1.2)';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
        }, 300);
    }
    
    // Add animation to product cards when they come into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
});
</script>
</body>
</html>