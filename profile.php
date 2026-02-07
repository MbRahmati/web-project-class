<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];
$success = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name']);
    $password = $_POST['password'];
    
    if (empty($fullName)) {
        $error = "نام نمی‌تواند خالی باشد.";
    } else {
        try {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, password = ? WHERE id = ?");
                $stmt->execute([$fullName, $hash, $userId]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?");
                $stmt->execute([$fullName, $userId]);
            }
            $success = true;
            $_SESSION['user_name'] = $fullName; // Update session
        } catch (PDOException $e) {
            $error = "خطا: " . $e->getMessage();
        }
    }
}

$user = $pdo->query("SELECT * FROM users WHERE id = $userId")->fetch();
$pageTitle = "ویرایش پروفایل";
include 'includes/header.php';
?>

<div class="row" style="display: flex; gap: 30px; margin-top: 30px;">
    <!-- Sidebar -->
    <aside style="width: 250px; flex-shrink: 0;">
        <div class="card">
            <ul style="border-top: 1px solid #eee; padding-top: 10px;">
                <li style="margin-bottom: 10px;"><a href="dashboard.php">داشبورد</a></li>
                <li style="margin-bottom: 10px;"><a href="profile.php" style="font-weight: bold; color: var(--primary-color);">ویرایش پروفایل</a></li>
                <li style="margin-bottom: 10px;"><a href="logout.php">خروج</a></li>
            </ul>
        </div>
    </aside>

    <!-- Content -->
    <div style="flex-grow: 1;">
        <div class="card">
            <h2 style="margin-bottom: 20px;">ویرایش اطلاعات حساب</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success">اطلاعات با موفقیت بروز شد.</div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>ایمیل (غیر قابل تغییر)</label>
                    <input type="text" class="form-control" value="<?php echo $user['email']; ?>" disabled style="background: #eee;">
                </div>

                <div class="form-group">
                    <label>نام و نام خانوادگی</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                </div>

                <div class="form-group">
                    <label>تغییر رمز عبور (در صورت تمایل)</label>
                    <input type="password" name="password" class="form-control" placeholder="رمز عبور جدید">
                </div>

                <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
