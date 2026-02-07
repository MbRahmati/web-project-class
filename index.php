<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = "صفحه اصلی";
include 'includes/header.php';
?>

<div class="hero" style="text-align: center; padding: 50px 0; background: #fff; margin-bottom: 30px; border-radius: 8px;">
    <h1>به فروشگاه ایران‌کالا خوش آمدید</h1>
    <p>بهترین محصولات با بهترین قیمت‌ها</p>
    <a href="shop.php" class="btn btn-primary" style="margin-top: 20px;">مشاهده محصولات</a>
</div>

<section class="featured-products">
    <h2>جدیدترین محصولات</h2>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        <?php
        // Fetch latest 4 products
        $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
        $products = $stmt->fetchAll();

        foreach ($products as $product):
        ?>
            <div class="card product-card">
                <img src="<?php echo asset($product['image_url']); ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;">
                <h3 style="font-size: 1.1rem; margin: 10px 0;"><?php echo $product['name']; ?></h3>
                <p class="price" style="font-weight: bold; color: var(--primary-color);"><?php echo formatPricePersian($product['price']); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 10px;">مشاهده و خرید</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
