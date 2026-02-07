<?php
session_start();
// Fix relative path for includes since we are in /admin
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

// Handle Admin Login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        redirect('admin/index.php');
    } else {
        $error = "نام کاربری یا رمز عبور اشتباه است.";
    }
}

// Check Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>ورود مدیریت</title>
        <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />
        <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    </head>
    <body style="background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh;">
        <div class="card" style="width: 300px; padding: 30px;">
            <h3 style="text-align: center; margin-bottom: 20px;">ورود به پنل مدیریت</h3>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <input type="text" name="username" class="form-control" placeholder="نام کاربری" required style="margin-bottom: 10px;">
                <input type="password" name="password" class="form-control" placeholder="رمز عبور" required style="margin-bottom: 10px;">
                <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">ورود</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Dashboard Stats
$stats = [];
$stats['orders'] = $pdo->query("SELECT count(*) FROM orders")->fetchColumn();
$stats['products'] = $pdo->query("SELECT count(*) FROM products")->fetchColumn();
$stats['users'] = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$stats['revenue'] = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$pageTitle = "پیشخوان مدیریت";
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <style>
        .admin-nav { background: #2c3e50; color: #fff; padding: 10px 0; }
        .admin-nav a { color: #fff; margin-left: 20px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .stat-val { font-size: 2rem; font-weight: bold; color: var(--primary-color); }
        .stat-label { color: #777; }
    </style>
</head>
<body>

<header class="admin-nav">
    <div class="container d-flex" style="display: flex; justify-content: space-between;">
        <div style="font-weight: bold;">پنل مدیریت ایران‌کالا</div>
        <nav>
            <a href="index.php">پیشخوان</a>
            <a href="products.php">محصولات</a>
            <a href="orders.php">سفارشات</a>
            <a href="comments.php">نظرات</a>
            <a href="../index.php" target="_blank" style="color: #4cd137;">مشاهده سایت</a>
            <a href="logout.php" style="color: #e74c3c;">خروج</a>
        </nav>
    </div>
</header>

<div class="container" style="margin-top: 30px;">
    <h1>پیشخوان</h1>
    
    <div class="row" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
        <div class="stat-card">
            <div class="stat-val"><?php echo toPersianNum($stats['orders']); ?></div>
            <div class="stat-label">تعداد سفارشات</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?php echo toPersianNum($stats['products']); ?></div>
            <div class="stat-label">تعداد محصولات</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?php echo toPersianNum($stats['users']); ?></div>
            <div class="stat-label">کاربران ثبت‌نامی</div>
        </div>
        <div class="stat-card">
            <div class="stat-val" style="font-size: 1.5rem;"><?php echo formatPricePersian($stats['revenue']); ?></div>
            <div class="stat-label">درآمد کل</div>
        </div>
    </div>
</div>

</body>
</html>
