<?php session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات المنتج | جورج ماركت</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="../css/add_style.css">
</head>

<body>

    <div class="add-container">
        <header class="add-header">
            <span class="material-symbols-outlined" style="font-size: 48px; color: #2563eb;">edit_note</span>
            <h1>تعديل المنتج</h1>
            <p>قم بتحديث بيانات الجهاز الكهربائي المختارة</p>
        </header>

        <form action="process_edit.php" method="post">
            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="p_name">اسم المنتج</label>
                    <input type="text" id="p_name" placeholder="اسم المنتج الحالي"
                        value=<?= $_SESSION['products'][$_SESSION['id']]['name'] ?>>
                </div>

                <div class="form-group">
                    <label for="category">التصنيف</label>
                    <select id="category">
                        <option value="screens">شاشات</option>
                        <option value="fridges" selected>ثلاجات</option>
                        <option value="washers">غسالات</option>
                        <option value="ac">تكييفات</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="brand">الماركة</label>
                    <input type="text" id="brand" value=<?= $_SESSION['products'][$_SESSION['id']]['brand'] ?>>
                </div>

                <div class="form-group">
                    <label for="price">السعر الحالي (ج.م)</label>
                    <input type="number" id="price" value=<?= $_SESSION['products'][$_SESSION['id']]['price'] ?>>
                </div>

                <div class="form-group">
                    <label for="stock">الكمية المتوفرة</label>
                    <input type="number" id="stock" value=<?= $_SESSION['products'][$_SESSION['id']]['stock'] ?>>
                </div>

                <div class="form-group full-width">
                    <label>صورة المنتج</label>
                    <div
                        style="display: flex; align-items: center; gap: 20px; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <div
                            style="width: 80px; height: 80px; background: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1;">
                            <span class="material-symbols-outlined"
                                style="color: #94a3b8; font-size: 40px;">image</span>
                        </div>

                        <div style="flex-grow: 1;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 8px;">هل تريد تغيير الصورة؟</p>
                            <button type="button" onclick="document.getElementById('file-input').click()"
                                style="background: white; border: 1px solid #2563eb; color: #2563eb; padding: 5px 15px; border-radius: 8px; font-family: 'Cairo'; cursor: pointer; font-size: 0.8rem; font-weight: 700;">
                                اختار صورة جديدة
                            </button>
                            <input type="file" id="file-input" hidden>
                        </div>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="desc">وصف المنتج (المواصفات)</label>
                    <textarea id="desc" rows="4"
                        placeholder="اكتب المواصفات المعدلة هنا..."><?= $_SESSION['products'][$_SESSION['id']]['description'] ?></textarea>
                </div>
            </div>

            <div class="btns-group">
                <button type="submit" class="btn-save">تحديث المنتج</button>
                <a href="admin.php" class="btn-cancel">رجوع للأدمن</a>
            </div>
        </form>
    </div>

</body>

</html>