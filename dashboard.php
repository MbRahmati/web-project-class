<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pageTitle = "داشبورد کاربر";
include 'includes/header.php';

$userId = $_SESSION['user_id'];
$user = $pdo->query("SELECT * FROM users WHERE id = $userId")->fetch();

// Recent orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();
?>

<div class="row" style="display: flex; gap: 30px; margin-top: 30px;">
    <!-- Sidebar -->
    <aside style="width: 250px; flex-shrink: 0;">
        <div class="card">
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="width: 80px; height: 80px; background: #eee; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #777;">👤</div>
                <h4><?php echo $user['full_name']; ?></h4>
                <div style="font-size: 0.9rem; color: #777;"><?php echo $user['email']; ?></div>
            </div>
            
            <ul style="border-top: 1px solid #eee; padding-top: 10px;">
                <li style="margin-bottom: 10px;"><a href="dashboard.php" style="font-weight: bold; color: var(--primary-color);">داشبورد</a></li>
                <li style="margin-bottom: 10px;"><a href="profile.php">ویرایش پروفایل</a></li>
                <li style="margin-bottom: 10px;"><a href="logout.php">خروج</a></li>
            </ul>
        </div>
    </aside>

    <!-- Content -->
    <div style="flex-grow: 1;">
        <h2>لیست سفارش‌های شما</h2>
        
        <?php if (empty($orders)): ?>
            <div class="alert alert-info">شما هنوز سفارشی ثبت نکرده‌اید.</div>
        <?php else: ?>
            <div class="card" style="padding: 0;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9f9f9; text-align: right;">
                            <th style="padding: 15px;">شماره سفارش</th>
                            <th style="padding: 15px;">تاریخ</th>
                            <th style="padding: 15px;">مبلغ کل</th>
                            <th style="padding: 15px;">وضعیت</th>
                            <th style="padding: 15px;">جزئیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px;"><?php echo toPersianNum($order['id']); ?></td>
                                <td style="padding: 15px; direction: ltr; text-align: right;"><?php echo formatDatePersian($order['created_at']); ?></td>
                                <td style="padding: 15px;"><?php echo formatPricePersian($order['total_amount']); ?></td>
                                <td style="padding: 15px;">
                                    <?php
                                    $statusMap = [
                                        'pending' => ['در انتظار', 'warning'],
                                        'paid' => ['پرداخت شده', 'info'],
                                        'shipped' => ['ارسال شده', 'primary'],
                                        'completed' => ['تکمیل شده', 'success'],
                                        'cancelled' => ['لغو شده', 'danger']
                                    ];
                                    $st = $statusMap[$order['status']] ?? [$order['status'], 'secondary'];
                                    echo "<span class='btn' style='background: var(--{$st[1]}); color: #fff; padding: 5px 10px; font-size: 0.8rem; cursor: default;'>{$st[0]}</span>";
                                    ?>
                                </td>
                                <td style="padding: 15px;">
                                    <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.9rem;">مشاهده</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
