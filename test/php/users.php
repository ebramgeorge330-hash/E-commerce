<?php
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> جورج ماركت | الرئيسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../css/main_style.css">
</head>

<body>

    <nav class="navbar">
        <a href="#" class="logo">
            <span class="material-symbols-outlined">bolt</span>
            جورج ماركت
        </a>

        <ul class="nav-links">
            <li><a href="#" class="active"><span class="material-symbols-outlined">home</span> الرئيسية</a></li>
            <li><a href="#"><span class="material-symbols-outlined">storefront</span> المتجر</a></li>
            <li><a href="#"><span class="material-symbols-outlined">sell</span> العروض</a></li>
            <li><a href="#"><span class="material-symbols-outlined">info</span> عن الشركة</a></li>
        </ul>

        <div class="search-container">
            <div class="search-bar">
                <input type="text" placeholder="ابحث عن جهاز أو ماركة...">
                <span class="material-symbols-outlined" style="color: #94a3b8;">search</span>
            </div>
        </div>

        <div class="nav-actions">
            <a href="#" class="icon-link">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span class="badge">0</span>
            </a>
            <a href="Signup.php" class="btn-user">
                <span class="material-symbols-outlined">account_circle</span>
                <?php
                if (isset($_SESSION['user'])) {
                    echo $_SESSION['user']['name'];
                } else {
                    echo "حسابي";
                }
                ?>
            </a>
        </div>
    </nav>

    <header class="hero">
        <h1>أكبر متجر للأجهزة الكهربائية</h1>
        <p>جودة عالمية، ضمان معتمد، وأفضل أسعار في مصر</p>
        <button
            style="background: white; color: #2563eb; padding: 12px 30px; border: none; border-radius: 50px; font-family: 'Cairo'; font-weight: 800; cursor: pointer;">
            تسوق العروض الآن
        </button>
    </header>

    <main>
        <h2 class="section-title">تسوق حسب القسم</h2>
        <div class="categories-grid">
            <div class="cat-card">
                <span class="material-symbols-outlined">tv</span>
                <h4>شاشات</h4>
            </div>
            <div class="cat-card">
                <span class="material-symbols-outlined">kitchen</span>
                <h4>ثلاجات</h4>
            </div>
            <div class="cat-card">
                <span class="material-symbols-outlined">local_laundry_service</span>
                <h4>غسالات</h4>
            </div>
            <div class="cat-card">
                <span class="material-symbols-outlined">microwave</span>
                <h4>ميكروويف</h4>
            </div>
            <div class="cat-card">
                <span class="material-symbols-outlined">ac_unit</span>
                <h4>تكييفات</h4>
            </div>
            <div class="cat-card">
                <span class="material-symbols-outlined">blender</span>
                <h4>خلاطات</h4>
            </div>
        </div>
        <section class="container">
            <h2 class="section-title">أحدث المنتجات</h2>
            <div class="products-grid">


                <?php if (count($_SESSION['products']) != 0): ?>
                    <?php foreach ($_SESSION['products'] as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?= $product['product_image'] ?>" alt="">
                                <span class="tag">جديد</span>
                            </div>
                            <div class="product-info">
                                <p class="category-name"><?= $product['category'] ?></p>
                                <h3><?= $product['name'] ?></h3>
                                <div class="rating">
                                    <span class="material-symbols-outlined">star</span>
                                    <span>4.8</span>
                                </div>
                                <div class="price-box">
                                    <span class="price"><?= $product['price'] ?></span>
                                </div>
                                <button class="add-btn">
                                    <span class="material-symbols-outlined">shopping_cart</span>
                                    إضافة للسلة
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>


            </div>
        </section>
    </main>

    <footer class="footer">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 30px;">
            <div>
                <h3 style="margin-bottom: 20px;">كهرباء ماركت</h3>
                <p style="max-width: 300px; opacity: 0.8;">نحن نوفر لك أفضل الأجهزة الكهربائية بأعلى جودة وضمان حقيقي.
                </p>
            </div>
            <div>
                <h4 style="margin-bottom: 15px;">روابط سريعة</h4>
                <ul style="opacity: 0.8;">
                    <li>سياسة الخصوصية</li>
                    <li>الشحن والتوصيل</li>
                    <li>اتصل بنا</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 جميع الحقوق محفوظة | إبرام جورج
        </div>
    </footer>

</body>

</html>