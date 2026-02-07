<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    setFlashMessage('global', 'سفارش یافت نشد.', 'danger');
    redirect('dashboard.php');
}

$pageTitle = "جزئیات سفارش #" . toPersianNum($orderId);

// Get Items
$iStmt = $pdo->prepare("SELECT oi.*, p.name, p.image_url FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$iStmt->execute([$orderId]);
$items = $iStmt->fetchAll();

include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>جزئیات سفارش #<?php echo toPersianNum($orderId); ?></h2>
        <a href="dashboard.php" class="btn" style="background: #ccc;">بازگشت</a>
    </div>

    <div class="card">
        <div style="display: flex; gap: 40px; flex-wrap: wrap; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 20px;">
            <div>
                <strong>تاریخ سفارش:</strong>
                <span><?php echo formatDatePersian($order['created_at']); ?></span>
            </div>
            <div>
                <strong>وضعیت:</strong>
                <?php
                $statusMap = [
                    'pending' => 'در انتظار',
                    'paid' => 'پرداخت شده',
                    'shipped' => 'ارسال شده',
                    'completed' => 'تکمیل شده',
                    'cancelled' => 'لغو شده'
                ];
                echo $statusMap[$order['status']] ?? $order['status'];
                ?>
            </div>
            <div>
                <strong>مبلغ کل:</strong>
                <span style="color: var(--primary-color); font-weight: bold;"><?php echo formatPricePersian($order['total_amount']); ?></span>
            </div>
            <div>
                <strong>روش پرداخت:</strong>
                <span><?php echo ($order['payment_method'] == 'online') ? 'اینترنتی' : $order['payment_method']; ?></span>
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <strong>آدرس ارسال:</strong>
            <p style="margin-top: 5px; color: #555;"><?php echo $order['shipping_address']; ?></p>
        </div>

        <h3>اقلام سفارش</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f9f9f9; text-align: right;">
                    <th style="padding: 10px;">محصول</th>
                    <th style="padding: 10px;">تعداد</th>
                    <th style="padding: 10px;">قیمت واحد</th>
                    <th style="padding: 10px;">مبلغ کل</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px; display: flex; align-items: center; gap: 10px;">
                            <img src="<?php echo asset($item['image_url']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a>
                        </td>
                        <td style="padding: 10px;"><?php echo toPersianNum($item['quantity']); ?></td>
                        <td style="padding: 10px;"><?php echo formatPricePersian($item['unit_price']); ?></td>
                        <td style="padding: 10px; font-weight: bold;"><?php echo formatPricePersian($item['quantity'] * $item['unit_price']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
