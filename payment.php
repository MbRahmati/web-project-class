<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || empty($_SESSION['cart']) || empty($_SESSION['checkout'])) {
    redirect('cart.php');
}

// Logic for processing payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate Fake Card Info
    $cardNumber = str_replace('-', '', $_POST['card_number']);
    $cvv2 = $_POST['cvv2'];
    
    // Simple validation simulation
    if (strlen($cardNumber) == 16 && strlen($cvv2) >= 3) {
        // SUCCESS
        try {
            $pdo->beginTransaction();
            
            // 1. Create Order
            $userId = $_SESSION['user_id'];
            $totalAmount = $_SESSION['checkout']['amount'];
            $address = $_SESSION['checkout']['address'] . " - کد پستی: " . $_SESSION['checkout']['postal_code'];
            
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method) VALUES (?, ?, 'paid', ?, 'online')");
            $stmt->execute([$userId, $totalAmount, $address]);
            $orderId = $pdo->lastInsertId();
            
            // 2. Create Order Items & Update Stock
            foreach ($_SESSION['cart'] as $pid => $qty) {
                // Get current price
                $pStmt = $pdo->prepare("SELECT price, stock_quantity FROM products WHERE id = ?");
                $pStmt->execute([$pid]);
                $prod = $pStmt->fetch(); // Assuming product exists and stock checked before
                
                // Add Item
                $iStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
                $iStmt->execute([$orderId, $pid, $qty, $prod['price']]);
                
                // Update Stock
                $uStmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $uStmt->execute([$qty, $pid]);
            }
            
            $pdo->commit();
            
            // Clear Cart and Checkout Session
            unset($_SESSION['cart']);
            unset($_SESSION['checkout']);
            
            redirect('success.php?order_id=' . $orderId);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "خطا در پردازش سفارش: " . $e->getMessage();
        }
        
    } else {
        $error = "اطلاعات کارت نامعتبر است.";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>درگاه پرداخت اینترنتی</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <style>
        body { font-family: 'Vazirmatn', sans-serif; background: #f0f4f7; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .gateway-card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        .logo { font-size: 1.5rem; font-weight: bold; color: #2ecc71; margin-bottom: 20px; }
        .amount { margin-bottom: 30px; font-size: 1.2rem; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit; text-align: center; direction: ltr; }
        button { width: 100%; padding: 12px; background: #2ecc71; color: #fff; border: none; border-radius: 4px; font-size: 1.1rem; cursor: pointer; font-family: inherit; }
        button:hover { background: #27ae60; }
        .cancel { display: block; margin-top: 15px; color: #777; font-size: 0.9rem; text-decoration: none; }
        .error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="gateway-card">
    <div class="logo">شبکه الکترونیکی پرداخت شاپرک</div>
    
    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="amount">
        مبلغ قابل پرداخت: <strong><?php echo number_format($_SESSION['checkout']['amount']); ?> ریال</strong> (نمایشی)
    </div>

    <form method="POST" action="">
        <input type="text" name="card_number" placeholder="شماره کارت (۱۶ رقم)" maxlength="16" required value="6037991122334455">
        <div style="display: flex; gap: 10px;">
            <input type="text" name="cvv2" placeholder="CVV2" maxlength="4" required style="flex: 1;" value="1234">
            <input type="text" name="expiry" placeholder="تاریخ انقضا (ماه/سال)" style="flex: 1;" value="02/05">
        </div>
        <input type="password" name="pin2" placeholder="رمز دوم پویا" required value="123456">
        
        <button type="submit">پرداخت</button>
    </form>
    
    <a href="checkout.php" class="cancel">انصراف و بازگشت</a>
</div>

</body>
</html>
