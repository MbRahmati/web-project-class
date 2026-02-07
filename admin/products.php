<?php
session_start();
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    redirect('admin/index.php');
}

$action = $_GET['action'] ?? 'list';
$error = null;
$success = null;

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = $_POST['description']; // Allow HTML? maybe sanitzie basic
    $price = (int)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $categoryId = (int)$_POST['category_id'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $imagePath = isset($_POST['current_image']) ? $_POST['current_image'] : 'assets/images/placeholder.png';
    
    // Upload Image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Use absolute path for upload directory
        $uploadBaseDir = __DIR__ . '/../assets/images/';
        
        // Create directory if it doesn't exist (just in case)
        if (!is_dir($uploadBaseDir)) {
            mkdir($uploadBaseDir, 0755, true);
        }

        $fileExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . '_' . rand(1000, 9999) . '.' . $fileExt;
        $destination = $uploadBaseDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            // Store relative path in DB (consistent with existing data)
            $imagePath = 'assets/images/' . $fileName;
        } else {
            // Handle error silently or set a warning message, but proceed to save text data?
            // For now, let's keep the old image if upload fails
            // Or maybe set an error message
            // $error = "آپلود تصویر انجام نشد."; // We can't easily break the flow here without refactoring
        }
    }

    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, category_id, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $stock, $categoryId, $imagePath])) {
            $success = "محصول افزوده شد.";
        }
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock_quantity=?, category_id=?, image_url=? WHERE id=?");
        if ($stmt->execute([$name, $description, $price, $stock, $categoryId, $imagePath, $id])) {
            $success = "محصول ویرایش شد.";
        }
    }
}

// Handle Delete
if ($action == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    redirect('admin/products.php');
}

// Get Data for List
$products = $pdo->query("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Get Data for Edit
$editProduct = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $editProduct = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت محصولات</title>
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
    <h2>مدیریت محصولات</h2>
    
    <?php if ($success) echo "<div class='alert alert-success'>$success <a href='products.php'>بازگشت</a></div>"; ?>

    <?php if ($action == 'list'): ?>
        <a href="products.php?action=add" class="btn btn-primary" style="margin-bottom: 20px;">افزودن محصول جدید</a>
        <div class="card" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee; text-align: right;">
                    <th style="padding: 10px;">عکس</th>
                    <th style="padding: 10px;">نام</th>
                    <th style="padding: 10px;">دسته</th>
                    <th style="padding: 10px;">قیمت</th>
                    <th style="padding: 10px;">موجودی</th>
                    <th style="padding: 10px;">عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><img src="<?php echo asset($p['image_url']); ?>" width="50"></td>
                    <td style="padding: 10px;"><?php echo $p['name']; ?></td>
                    <td style="padding: 10px;"><?php echo $p['cat_name']; ?></td>
                    <td style="padding: 10px;"><?php echo formatPricePersian($p['price']); ?></td>
                    <td style="padding: 10px;"><?php echo toPersianNum($p['stock_quantity']); ?></td>
                    <td style="padding: 10px;">
                        <a href="products.php?action=edit&id=<?php echo $p['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #f39c12; color: #fff;">ویرایش</a>
                        <a href="products.php?action=delete&id=<?php echo $p['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #e74c3c; color: #fff;" onclick="return confirm('آیا مطمئن هستید؟')">حذف</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php else: // Add or Edit ?>
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h3><?php echo $action == 'add' ? 'افزودن محصول' : 'ویرایش محصول'; ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editProduct): ?>
                    <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $editProduct['image_url']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>نام محصول</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $editProduct['name'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>دسته‌بندی</label>
                    <select name="category_id" class="form-control">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($editProduct && $editProduct['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo $cat['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>قیمت (تومان)</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $editProduct['price'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>موجودی</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $editProduct['stock_quantity'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label>توضیحات</label>
                    <textarea name="description" class="form-control" rows="5"><?php echo $editProduct['description'] ?? ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label>تصویر</label>
                    <?php if ($editProduct): ?>
                        <br><img src="<?php echo asset($editProduct['image_url']); ?>" width="100" style="margin-bottom: 10px;">
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">ذخیره</button>
            </form>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
