<?php session_start();
if (!isset($_SESSION['product'])) {
    $_SESSION['product'] = [];
} ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج جديد | جورج ماركت</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="../css/add_style.css">
</head>

<body>

    <div class="add-container">
        <header class="add-header">
            <span class="material-symbols-outlined" style="font-size: 48px; color: #2563eb;">add_box</span>
            <h1>إضافة منتج جديد للمخزن</h1>
            <p>أدخل تفاصيل الجهاز الكهربائي بدقة</p>
        </header>

        <form action="process_add.php" method="POST">
            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="p_name">اسم المنتج</label>
                    <input type="text" id="p_name" name="product_name" placeholder="مثال: ثلاجة شارب 18 قدم" required>
                </div>

                <div class="form-group">
                    <label for="category">التصنيف</label>
                    <select id="category" name="category" required>
                        <option value="">اختر القسم...</option>
                        <option value="screens">شاشات</option>
                        <option value="fridges">ثلاجات</option>
                        <option value="washers">غسالات</option>
                        <option value="ac">تكييفات</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="brand">الماركة</label>
                    <input type="text" id="brand" name="brand" placeholder="توشيبا، سامسونج...">
                </div>

                <div class="form-group">
                    <label for="price">السعر الحالي (ج.م)</label>
                    <input type="number" id="price" name="price" placeholder="0.00" required>
                </div>

                <div class="form-group">
                    <label for="stock">الكمية المتوفرة</label>
                    <input type="number" id="stock" name="stock" placeholder="0" required>
                </div>

                <label for="">ادخل رابط الصوره</label>
                <input type="text" name="product_image">

                <div class="form-group full-width">
                    <label for="desc">وصف المنتج (المواصفات)</label>
                    <textarea id="desc" name="description" rows="4"
                        placeholder="اكتب مواصفات المنتج بالتفصيل..."></textarea>
                </div>
            </div>

            <div class="btns-group">
                <button name="add" class="btn-save"> حفظ المنتج ونشره </button>
                <a href="admin.php" class="btn-cancel">إلغاء</a>
            </div>
        </form>
    </div>

</body>

</html>