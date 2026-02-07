<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("محصول مورد نظر یافت نشد.");
}

$pageTitle = $product['name'];

// Fetch Comments
$cStmt = $pdo->prepare("SELECT c.*, u.full_name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.product_id = ? AND c.is_approved = 1 ORDER BY c.created_at DESC");
$cStmt->execute([$id]);
$comments = $cStmt->fetchAll();

include 'includes/header.php';
?>

<div class="card" style="margin-top: 20px;">
    <div class="row" style="display: flex; gap: 40px; flex-wrap: wrap;">
        <div class="col-image" style="flex: 1; min-width: 300px;">
            <img src="<?php echo asset($product['image_url']); ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; border-radius: 8px;">
        </div>
        
        <div class="col-info" style="flex: 2; min-width: 300px;">
            <div style="font-size: 0.9rem; color: #777; margin-bottom: 10px;">
                دسته‌بندی: <?php echo $product['category_name']; ?>
            </div>
            <h1 style="margin-bottom: 20px;"><?php echo $product['name']; ?></h1>
            
            <div class="description" style="margin-bottom: 30px; line-height: 1.8;">
                <?php echo nl2br($product['description']); ?>
            </div>
            
            <div class="product-actions" style="background: #f9f9f9; padding: 20px; border-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
                <div class="price" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-color);">
                    <?php echo formatPricePersian($product['price']); ?>
                </div>
                
                <form action="cart.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" class="form-control" style="width: 80px;">
                        <button type="submit" class="btn btn-primary">افزودن به سبد خرید</button>
                    <?php else: ?>
                        <button type="button" class="btn" disabled style="background: #ccc; cursor: not-allowed;">ناموجود</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h3>نظرات کاربران</h3>
    
    <?php if (empty($comments)): ?>
        <p>هنوز نظری برای این محصول ثبت نشده است.</p>
    <?php else: ?>
        <div class="comments-list">
            <?php foreach ($comments as $comment): ?>
                <div class="comment" style="border-bottom: 1px solid #eee; padding: 15px 0;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <strong><?php echo $comment['full_name']; ?></strong>
                        <span style="color: #f39c12;">
                            <?php for($i=0; $i<$comment['rating']; $i++) echo '★'; ?>
                        </span>
                    </div>
                    <p><?php echo nl2br(sanitize($comment['comment_text'])); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (isLoggedIn()): ?>
        <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            <h4>نظر خود را بنویسید</h4>
            <form action="submit_comment.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                
                <div class="form-group">
                    <label>امتیاز</label>
                    <select name="rating" class="form-control" style="width: 150px;">
                        <option value="5">۵ - عالی</option>
                        <option value="4">۴ - خوب</option>
                        <option value="3">۳ - معمولی</option>
                        <option value="2">۲ - بد</option>
                        <option value="1">۱ - خیلی بد</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>متن نظر</label>
                    <textarea name="comment_text" rows="4" class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">ثبت نظر</button>
            </form>
        </div>
    <?php else: ?>
        <p style="margin-top: 20px;">برای ثبت نظر، لطفاً <a href="login.php">وارد شوید</a>.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
