<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$pageTitle = "تسویه حساب";

// Calculate Total
$totalPrice = 0;
$ids = array_keys($_SESSION['cart']);
if (!empty($ids)) {
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // [id => price]
    
    foreach ($_SESSION['cart'] as $pid => $qty) {
        if (isset($products[$pid])) {
            $totalPrice += $products[$pid] * $qty;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = sanitize($_POST['address']);
    $postal_code = sanitize($_POST['postal_code']);
    
    if (empty($address) || empty($postal_code)) {
        $error = "لطفاً آدرس و کد پستی را وارد کنید.";
    } else {
        // Store shipping info in session temporarily for the payment page/step
        $_SESSION['checkout'] = [
            'address' => $address,
            'postal_code' => $postal_code,
            'amount' => $totalPrice
        ];
        
        redirect('payment.php');
    }
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px; max-width: 600px;">
    <div class="card">
        <h2 style="margin-bottom: 20px;">اطلاعات ارسال</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>مبلغ قابل پرداخت</label>
                <div style="font-size: 1.2rem; font-weight: bold; color: var(--primary-color);">
                    <?php echo formatPricePersian($totalPrice); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="address">آدرس پستی</label>
                <textarea name="address" id="address" rows="4" class="form-control" required><?php echo $_POST['address'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="postal_code">کد پستی</label>
                <input type="text" name="postal_code" id="postal_code" class="form-control" value="<?php echo $_POST['postal_code'] ?? ''; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">ادامه جهت پرداخت</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
