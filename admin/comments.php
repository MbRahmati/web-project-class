<?php
session_start();
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('admin/index.php');
}

// Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'approve') {
        $pdo->prepare("UPDATE comments SET is_approved = 1 WHERE id = ?")->execute([$id]);
        $msg = "نظر تایید شد.";
    } elseif ($_GET['action'] == 'delete') {
        $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$id]);
        $msg = "نظر حذف شد.";
    }
}

// Fetch Comments
$comments = $pdo->query("SELECT c.*, p.name as product_name, u.full_name FROM comments c JOIN products p ON c.product_id = p.id JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت نظرات</title>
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
    <h2>مدیریت نظرات</h2>
    <?php if (isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <div class="card" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee; text-align: right;">
                    <th style="padding: 10px;">محصول</th>
                    <th style="padding: 10px;">کاربر</th>
                    <th style="padding: 10px;">امتیاز</th>
                    <th style="padding: 10px;">نظر</th>
                    <th style="padding: 10px;">وضعیت</th>
                    <th style="padding: 10px;">عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $c): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><a href="../product.php?id=<?php echo $c['product_id']; ?>" target="_blank"><?php echo $c['product_name']; ?></a></td>
                    <td style="padding: 10px;"><?php echo $c['full_name']; ?></td>
                    <td style="padding: 10px; color: #f39c12;"><?php echo $c['rating']; ?> ★</td>
                    <td style="padding: 10px; width: 40%;"><?php echo nl2br(sanitize($c['comment_text'])); ?></td>
                    <td style="padding: 10px;">
                        <?php if ($c['is_approved']): ?>
                            <span class="btn" style="background: var(--success); color: #fff; padding: 2px 8px; font-size: 0.8rem; cursor: default;">تایید شده</span>
                        <?php else: ?>
                            <span class="btn" style="background: var(--warning); color: #333; padding: 2px 8px; font-size: 0.8rem; cursor: default;">در انتظار</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px;">
                        <?php if (!$c['is_approved']): ?>
                            <a href="comments.php?action=approve&id=<?php echo $c['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: var(--success); color: #fff;">تایید</a>
                        <?php endif; ?>
                        <a href="comments.php?action=delete&id=<?php echo $c['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: var(--danger); color: #fff;" onclick="return confirm('حذف شود؟')">حذف</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
