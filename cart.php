<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = "سبد خرید";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions (Add, Update, Remove)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $productId = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        // Check stock
        $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $prod = $stmt->fetch();
        
        if ($prod) {
            $currentQty = $_SESSION['cart'][$productId] ?? 0;
            $newQty = $currentQty + $quantity;
            
            if ($newQty <= $prod['stock_quantity']) {
                $_SESSION['cart'][$productId] = $newQty;
                setFlashMessage('global', 'محصول به سبد خرید اضافه شد.');
            } else {
                setFlashMessage('global', 'موجودی کافی نیست.', 'warning');
            }
        }
    } elseif ($action === 'update') {
        foreach ($_POST['qty'] as $pid => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                 // Check stock (simplified for batch update)
                 $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
                 $stmt->execute([$pid]);
                 $prod = $stmt->fetch();
                 
                 if ($prod && $qty <= $prod['stock_quantity']) {
                     $_SESSION['cart'][$pid] = $qty;
                 }
            } else {
                unset($_SESSION['cart'][$pid]);
            }
        }
        setFlashMessage('global', 'سبد خرید بروزرسانی شد.');
    } elseif ($action === 'remove') {
        $productId = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$productId]);
        setFlashMessage('global', 'محصول از سبد خرید حذف شد.');
    }
    
    // Redirect to avoid form resubmission
    redirect('cart.php');
}

// Fetch Cart Items Details
$cartItems = [];
$totalPrice = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    if (!empty($ids)) {
        $in  = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $p) {
            $qty = $_SESSION['cart'][$p['id']];
            $cartItems[] = [
                'product' => $p,
                'qty' => $qty,
                'subtotal' => $p['price'] * $qty
            ];
            $totalPrice += $p['price'] * $qty;
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <h1>سبد خرید</h1>
    
    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info" style="margin-top: 20px;">
            سبد خرید شما خالی است. <a href="shop.php" style="font-weight: bold;">مشاهده محصولات</a>
        </div>
    <?php else: ?>
        <div class="row" style="display: flex; gap: 30px; flex-wrap: wrap; margin-top: 20px;">
            <div class="col-items" style="flex: 2; min-width: 300px;">
                <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <div class="card" style="padding: 0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f9f9f9; text-align: right;">
                                    <th style="padding: 15px;">محصول</th>
                                    <th style="padding: 15px;">قیمت واحد</th>
                                    <th style="padding: 15px;">تعداد</th>
                                    <th style="padding: 15px;">قیمت کل</th>
                                    <th style="padding: 15px;">عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 15px; display: flex; align-items: center; gap: 10px;">
                                            <img src="<?php echo asset($item['product']['image_url']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                            <a href="product.php?id=<?php echo $item['product']['id']; ?>" style="font-weight: bold; font-size: 0.9rem;"><?php echo $item['product']['name']; ?></a>
                                        </td>
                                        <td style="padding: 15px;"><?php echo formatPricePersian($item['product']['price']); ?></td>
                                        <td style="padding: 15px;">
                                            <input type="number" name="qty[<?php echo $item['product']['id']; ?>]" value="<?php echo $item['qty']; ?>" min="1" max="<?php echo $item['product']['stock_quantity']; ?>" class="form-control" style="width: 70px;">
                                        </td>
                                        <td style="padding: 15px; color: var(--primary-color); font-weight: bold;">
                                            <?php echo formatPricePersian($item['subtotal']); ?>
                                        </td>
                                        <td style="padding: 15px;">
                                            <!-- To remove, we can use a separate form or a button that submits the main form with logic, but separate form is safer for simple logic -->
                                            <button type="submit" form="remove-form-<?php echo $item['product']['id']; ?>" class="btn" style="color: #d63031; background: none; padding: 0;">&times; حذف</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="margin-top: 20px; text-align: left;">
                         <button type="submit" class="btn" style="background: #ccc;">بروزرسانی سبد خرید</button>
                    </div>
                </form>

                <!-- Hidden removal forms -->
                <?php foreach ($cartItems as $item): ?>
                    <form id="remove-form-<?php echo $item['product']['id']; ?>" action="cart.php" method="POST">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                    </form>
                <?php endforeach; ?>
                
            </div>
            
            <div class="col-summary" style="flex: 1; min-width: 250px;">
                <div class="card">
                    <h3>خلاصه سفارش</h3>
                    <div style="display: flex; justify-content: space-between; margin-top: 20px; font-size: 1.1rem; font-weight: bold;">
                        <span>جمع کل:</span>
                        <span style="color: var(--primary-color);"><?php echo formatPricePersian($totalPrice); ?></span>
                    </div>
                    <?php if (isLoggedIn()): ?>
                        <a href="checkout.php" class="btn btn-primary" style="display: block; text-align: center; margin-top: 20px;">تسویه حساب</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" style="display: block; text-align: center; margin-top: 20px;">ورود و تسویه حساب</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Update cart count for header
    document.addEventListener("DOMContentLoaded", function() {
        var count = <?php echo array_sum($_SESSION['cart']); ?>;
        var cartCount = document.getElementById('cart-count');
        if (cartCount) {
            cartCount.innerText = '(' + count.toLocaleString('fa-IR') + ')';
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
