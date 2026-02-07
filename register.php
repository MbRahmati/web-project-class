<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = "ثبت‌نام";

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validation
    if (empty($fullName) || empty($email) || empty($password)) {
        $errors[] = "لطفاً تمام فیلدها را پر کنید.";
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = "رمز عبور و تکرار آن مطابقت ندارند.";
    }

    if (strlen($password) < 6) {
        $errors[] = "رمز عبور باید حداقل ۶ کاراکتر باشد.";
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "این ایمیل قبلاً ثبت‌نام شده است.";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$fullName, $email, $hashedPassword]);
            
            // Auto login or redirect
            setFlashMessage('global', 'ثبت‌نام با موفقیت انجام شد. لطفاً وارد شوید.');
            redirect('login.php');
            
        } catch (PDOException $e) {
            $errors[] = "خطا در ثبت‌نام: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="row" style="display: flex; justify-content: center; margin-top: 50px;">
    <div class="col-md-6" style="width: 100%; max-width: 400px;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 20px;">ثبت‌نام در ایران‌کالا</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="padding-right: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">نام و نام خانوادگی</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">ایمیل</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">رمز عبور</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">تکرار رمز عبور</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">ثبت‌نام</button>
            </form>
            
            <div style="text-align: center; margin-top: 15px;">
                <p>قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php" style="color: var(--primary-color);">وارد شوید</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
