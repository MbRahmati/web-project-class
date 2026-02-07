<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/SimpleGoogleLogin.php';

$pageTitle = "ورود";

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

// Initialize Google Client
$google = new SimpleGoogleLogin(GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_REDIRECT_URI);

// Handle Google Login Callback
if (isset($_GET['code'])) {
    if (GOOGLE_CLIENT_ID === 'YOUR_GOOGLE_CLIENT_ID') {
        $errors[] = "لطفاً ابتدا تنظیمات گوگل را در config.php انجام دهید.";
    } else {
        $token = $google->getAccessToken($_GET['code']);
        
        if ($token) {
            $userInfo = $google->getUserInfo($token);
            
            if ($userInfo && isset($userInfo['email'])) {
                $email = $userInfo['email'];
                $googleId = $userInfo['id'];
                $fullName = $userInfo['name'] ?? 'کاربر گوگل';
                
                // Check if user exists
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user) {
                    // Update Google ID if not set
                    if (empty($user['google_id'])) {
                        $pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?")->execute([$googleId, $user['id']]);
                    }
                    
                    // Login
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_email'] = $user['email'];
                    
                    setFlashMessage('global', 'خوش آمدید ' . $user['full_name']);
                    redirect('index.php');
                } else {
                    // Register new user
                    try {
                        // Generate random password
                        $randomPass = bin2hex(random_bytes(8));
                        $hashedPass = password_hash($randomPass, PASSWORD_DEFAULT);
                        
                        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, google_id) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$fullName, $email, $hashedPass, $googleId]);
                        
                        $newUserId = $pdo->lastInsertId();
                        
                        // Login
                        $_SESSION['user_id'] = $newUserId;
                        $_SESSION['user_name'] = $fullName;
                        $_SESSION['user_email'] = $email;
                        
                        setFlashMessage('global', 'ثبت‌نام با موفقیت انجام شد. خوش آمدید.');
                        redirect('index.php');
                        
                    } catch (PDOException $e) {
                         // Check for missing column error gracefully
                         if (strpos($e->getMessage(), "Unknown column 'google_id'") !== false) {
                            $errors[] = "خطای سیستم: دیتابیس آپدیت نشده است. لطفا فایل راهنما را بخوانید.";
                         } else {
                            $errors[] = "خطا در ثبت‌نام با گوگل: " . $e->getMessage();
                         }
                    }
                }
            } else {
                $errors[] = "دریافت اطلاعات کاربری از گوگل شکست خورد.";
            }
        } else {
            $errors[] = "دریافت توکن از گوگل شکست خورد.";
        }
    }
}

// Normal Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "لطفاً ایمیل و رمز عبور را وارد کنید.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            
            setFlashMessage('global', 'خوش آمدید ' . $user['full_name']);
            redirect('index.php');
        } else {
            $errors[] = "ایمیل یا رمز عبور اشتباه است.";
        }
    }
}

include 'includes/header.php';
?>

<div class="row" style="display: flex; justify-content: center; margin-top: 50px;">
    <div class="col-md-6" style="width: 100%; max-width: 400px;">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 20px;">ورود به ایران‌کالا</h2>
            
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
                    <label for="email">ایمیل</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">رمز عبور</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">ورود</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
                <p>یا ورود با</p>
                <?php if (GOOGLE_CLIENT_ID === 'YOUR_GOOGLE_CLIENT_ID'): ?>
                    <button class="btn" style="background: #db4437; color: #fff; width: 100%; opacity: 0.7; cursor: not-allowed;" disabled title="تنظیمات گوگل انجام نشده است">Google (تنظیم نشده)</button>
                    <p style="font-size: 0.8rem; color: #777; margin-top: 5px;">برای فعال‌سازی، فایل راهنما را مطالعه کنید.</p>
                <?php else: ?>
                    <a href="<?php echo $google->getAuthUrl(); ?>" class="btn" style="background: #db4437; color: #fff; width: 100%;">Google</a>
                <?php endif; ?>
            </div>

            <div style="text-align: center; margin-top: 15px;">
                <p>حساب کاربری ندارید؟ <a href="register.php" style="color: var(--primary-color);">ثبت‌نام کنید</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
