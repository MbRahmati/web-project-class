<?php
session_start();
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('admin/index.php');
}

// Handle Status Change
if (isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $orderId]);
    $msg = "وضعیت سفارش بروز شد.";
}

$orders = $pdo->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت سفارشات</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    
<header style="background: #2c3e50; padding: 10px 0;">
    <div class="container">
        <nav style="display: flex; gap: 20px;">
            <a href="index.php" style="color: #fff;">بازگشت به پیشخوان</a>
        </nav>
    </div>
</header>

<div class="container" style="margin-top: 30px;">
    <h2>مدیریت سفارشات</h2>
    <?php if (isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <div class="card" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee; text-align: right;">
                    <th style="padding: 10px;">#</th>
                    <th style="padding: 10px;">کاربر</th>
                    <th style="padding: 10px;">مبلغ</th>
                    <th style="padding: 10px;">تاریخ</th>
                    <th style="padding: 10px;">وضعیت</th>
                    <th style="padding: 10px;">عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo toPersianNum($o['id']); ?></td>
                    <td style="padding: 10px;"><?php echo $o['full_name']; ?></td>
                    <td style="padding: 10px;"><?php echo formatPricePersian($o['total_amount']); ?></td>
                    <td style="padding: 10px; direction: ltr; text-align: right;"><?php echo toPersianNum(date('Y/m/d H:i', strtotime($o['created_at']))); ?></td>
                    <td style="padding: 10px;">
                        <span style="font-weight: bold;">
                        <?php 
                        $statusMap = [
                            'pending' => 'در انتظار',
                            'paid' => 'پرداخت شده',
                            'shipped' => 'ارسال شده',
                            'completed' => 'تکمیل شده',
                            'cancelled' => 'لغو شده'
                        ];
                        echo $statusMap[$o['status']] ?? $o['status'];
                        ?>
                        </span>
                    </td>
                    <td style="padding: 10px;">
                        <form method="POST" style="display: inline-flex; gap: 5px;">
                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                            <select name="status" style="padding: 5px;">
                                <option value="pending" <?php echo $o['status']=='pending'?'selected':''; ?>>در انتظار</option>
                                <option value="paid" <?php echo $o['status']=='paid'?'selected':''; ?>>پرداخت شده</option>
                                <option value="shipped" <?php echo $o['status']=='shipped'?'selected':''; ?>>ارسال شده</option>
                                <option value="completed" <?php echo $o['status']=='completed'?'selected':''; ?>>تکمیل شده</option>
                                <option value="cancelled" <?php echo $o['status']=='cancelled'?'selected':''; ?>>لغو شده</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">تغییر</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
