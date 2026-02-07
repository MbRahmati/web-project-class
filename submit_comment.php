<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    setFlashMessage('global', 'برای ثبت نظر باید وارد شوید.', 'danger');
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)$_POST['product_id'];
    $userId = $_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment_text']);
    
    // Validation
    if ($rating < 1 || $rating > 5) {
        setFlashMessage('global', 'امتیاز نامعتبر است.', 'danger');
        redirect('product.php?id=' . $productId);
    }
    
    if (empty($comment)) {
        setFlashMessage('global', 'متن نظر نمی‌تواند خالی باشد.', 'danger');
        redirect('product.php?id=' . $productId);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (product_id, user_id, rating, comment_text, is_approved) VALUES (?, ?, ?, ?, 0)");
        $stmt->execute([$productId, $userId, $rating, $comment]);
        
        setFlashMessage('global', 'نظر شما ثبت شد و پس از تایید مدیریت نمایش داده خواهد شد.');
    } catch (PDOException $e) {
        setFlashMessage('global', 'خطا در ثبت نظر: ' . $e->getMessage(), 'danger');
    }
    
    redirect('product.php?id=' . $productId);
} else {
    redirect('index.php');
}
