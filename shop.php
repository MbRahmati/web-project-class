<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = "فروشگاه";
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['q']) ? sanitize($_GET['q']) : null;

// Build Query
$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($categoryId) {
    $query .= " AND category_id = ?";
    $params[] = $categoryId;
}

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get Categories
$catStmt = $pdo->query("SELECT * FROM categories");
$categories = $catStmt->fetchAll();

include 'includes/header.php';
?>

<div class="row" style="display: flex; gap: 30px;">
    <!-- Sidebar -->
    <aside style="width: 250px; flex-shrink: 0;">
        <div class="card">
            <h3>دسته‌بندی‌ها</h3>
            <ul style="margin-top: 10px;">
                <li style="margin-bottom: 8px;">
                    <a href="shop.php" class="<?php echo !$categoryId ? 'active-cat' : ''; ?>" style="font-weight: <?php echo !$categoryId ? 'bold' : 'normal'; ?>; color: <?php echo !$categoryId ? 'var(--primary-color)' : 'inherit'; ?>;">همه محصولات</a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li style="margin-bottom: 8px;">
                        <a href="shop.php?category=<?php echo $cat['id']; ?>" style="color: <?php echo ($categoryId == $cat['id']) ? 'var(--primary-color)' : 'inherit'; ?>; font-weight: <?php echo ($categoryId == $cat['id']) ? 'bold' : 'normal'; ?>">
                            <?php echo $cat['name']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>

    <!-- Products -->
    <div style="flex-grow: 1;">
        <div class="d-flex" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>محصولات</h2>
            <form action="shop.php" method="GET" style="display: flex;">
                <input type="text" name="q" placeholder="جستجو..." value="<?php echo $search; ?>" class="form-control" style="width: 200px; border-radius: 0 8px 8px 0; border-left: 0;">
                <button type="submit" class="btn btn-primary" style="border-radius: 8px 0 0 8px;">جستجو</button>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="alert alert-warning">محصولی یافت نشد.</div>
        <?php else: ?>
            <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                <?php foreach ($products as $product): ?>
                    <div class="card product-card">
                        <img src="<?php echo asset($product['image_url']); ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: 180px; object-fit: cover; border-radius: 4px;">
                        <h3 style="font-size: 1rem; margin: 10px 0; height: 40px; overflow: hidden;"><?php echo $product['name']; ?></h3>
                        <p class="price" style="font-weight: bold; color: var(--primary-color); margin-bottom: 15px;"><?php echo formatPricePersian($product['price']); ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">مشاهده</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
