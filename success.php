<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php');
}

$pageTitle = "سفارش موفق";
include 'includes/header.php';
?>

<div class="container" style="margin-top: 50px; text-align: center;">
    <div class="card" style="padding: 50px;">
        <div style="font-size: 4rem; color: var(--success); margin-bottom: 20px;">✓</div>
        <h1 style="color: var(--success);">پرداخت با موفقیت انجام شد!</h1>
        <p style="font-size: 1.2rem; margin-top: 20px;">شماره سفارش شما: <strong><?php echo toPersianNum($order['id']); ?></strong></p>
        <p>با تشکر از خرید شما. سفارش شما ثبت شد و به زودی پردازش خواهد شد.</p>
        
        <div style="margin-top: 40px; display: flex; gap: 20px; justify-content: center;">
            <a href="dashboard.php" class="btn btn-primary">پیگیری سفارش</a>
            <a href="index.php" class="btn" style="background: #eee; color: #333;">بازگشت به خانه</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
