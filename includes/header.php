<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?><?php echo APP_NAME; ?></title>
    
    <!-- Vazirmatn Font (CDN) -->
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <div class="right-nav">
                <a href="<?php echo BASE_URL; ?>" class="logo"><?php echo APP_NAME; ?></a>
                <ul class="nav-links d-inline-flex">
                    <li><a href="<?php echo BASE_URL; ?>">خانه</a></li>
                    <li><a href="<?php echo BASE_URL; ?>shop.php">محصولات</a></li>
                    <!-- Categories (Dynamic ideally, static for now) -->
                </ul>
            </div>
            
            <div class="left-nav">
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo BASE_URL; ?>dashboard.php" class="btn"><?php echo getFlashMessage('user_name') ?? 'حساب کاربری'; ?></a>
                    <a href="<?php echo BASE_URL; ?>cart.php" class="btn">سبد خرید <span id="cart-count">(۰)</span></a>
                    <a href="<?php echo BASE_URL; ?>logout.php" class="btn">خروج</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>login.php" class="btn">ورود / ثبت‌نام</a>
                    <a href="<?php echo BASE_URL; ?>cart.php" class="btn">سبد خرید <span id="cart-count">(۰)</span></a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<main class="container">
    <!-- Flash Messages -->
    <?php 
    $flash = getFlashMessage('global');
    if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo $flash['message']; ?>
        </div>
    <?php endif; ?>
