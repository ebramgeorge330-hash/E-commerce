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
    <title>إنشاء حساب</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">
        <div class="auth-header">
            <h2>حساب جديد</h2>
            <p>انضم إلينا وابدأ إدارة مشاريعك</p>
        </div>

        <form action="signup_process.php" method="POST">
            <div class="input-group">
                <span class="material-symbols-outlined">person</span>
                <input type="text" name="fullname" placeholder="الاسم الكامل" required>
            </div>

            <div class="input-group">
                <span class="material-symbols-outlined">mail</span>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>

            <div class="input-group">
                <span class="material-symbols-outlined">lock</span>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>

            <div class="input-group">
                <span class="material-symbols-outlined">shield_lock</span>
                <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>

            </div>

            <button name="signup" type="submit" class="btn-primary">تسجيل الحساب</button>
        </form>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<p class='error'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }
        ?>

        <div class="auth-footer">
            لديك حساب بالفعل؟ <a href="Login.php">سجل دخولك</a>
        </div>
    </div>

</body>

</html>