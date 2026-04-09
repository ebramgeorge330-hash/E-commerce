<?php
session_start();
if (!isset($_SESSION['users']) || !isset($_SESSION['createuser'])) {
    $_SESSION['users'] = [];
    $_SESSION['createuser'] = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">
        <div class="auth-header">
            <h2>أهلاً بك مجدداً</h2>
            <p>قم بتسجيل الدخول لمتابعة عملك</p>
        </div>

        <form action="login_process.php" method="POST">
            <div class="input-group">
                <span class="material-symbols-outlined">mail</span>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>

            <div class="input-group">
                <span class="material-symbols-outlined">lock</span>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>
            <?php
            
            if (isset($_SESSION['error'])) {
                echo "<p class='error'>" . $_SESSION['error'] . "</p>";
                unset($_SESSION['error']);
            }
            ?>

            <button type="submit" name="login" class="btn-primary">دخول</button>
        </form>

        <div class="auth-footer">
            ليس لديك حساب؟ <a href="Signup.php">إنشاء حساب جديد</a>
        </div>
    </div>

</body>

</html>