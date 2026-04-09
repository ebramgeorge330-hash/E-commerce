<?php
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
} ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | الإدارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="../css/admin_style.css">
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="material-symbols-outlined">shield_person</span>
            لوحة الإدارة
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><span class="material-symbols-outlined">dashboard</span> الرئيسية</a></li>
            <li><a href="#"><span class="material-symbols-outlined">inventory_2</span> إدارة المنتجات</a></li>
            <li><a href="#"><span class="material-symbols-outlined">orders</span> الطلبات</a></li>
            <li><a href="#"><span class="material-symbols-outlined">group</span> المستخدمين</a></li>
            <li><a href="#"><span class="material-symbols-outlined">analytics</span> التقارير</a></li>
            <li><a href="#"><span class="material-symbols-outlined">settings</span> الإعدادات</a></li>
            <li style="margin-top: auto;">
                <a href="Login.php" style="color: #ee5d50;">
                    <span class="material-symbols-outlined">logout</span> تسجيل الخروج
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="header-admin">
            <h1>مرحباً، إبرام جورج</h1>
            <div class="admin-profile">
                <span>الأربعاء، 8 أبريل 2026</span>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><span class="material-symbols-outlined">payments</span></div>
                <div class="stat-info">
                    <h3>إجمالي المبيعات</h3>
                    <p>0 ج.م</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><span class="material-symbols-outlined">shopping_cart</span></div>
                <div class="stat-info">
                    <h3>طلبات اليوم</h3>
                    <p>0 طلب</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><span class="material-symbols-outlined">person_add</span></div>
                <div class="stat-info">
                    <h3>عملاء جدد</h3>
                    <p>0</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><span class="material-symbols-outlined">inventory</span></div>
                <div class="stat-info">
                    <h3>المنتجات النشطة</h3>
                    <p>0</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>إدارة المخزون</h2>
                <a href="add.php" class="btn-add">
                    <span class="material-symbols-outlined">add</span>
                    اضافه منتج جديد
                </a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>المنتج</th>
                        <th>التصنيف</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th>التحكم</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (count($_SESSION['products']) != 0): ?>
                        <?php foreach ($_SESSION['products'] as $i => $product): ?>
                            <tr>
                                <td>
                                    <?= $i + 1 ?>
                                </td>
                                <td><?= $product['name'] ?></td>
                                <td><?= $product['category'] ?></td>
                                <td><?= $product['price'] ?></td>
                                <td><?= $product['stock'] ?></td>
                                <td> <?php

                                if ($product['stock'] <= 0) {

                                    echo "<span class='status-pill status-warning'>غير متوفر</span>";
                                } else {

                                    echo "<span class='status-pill status-success'>متوفر</span>";
                                }


                                ?> </td>

                                <td>
                                    <div class="action-btns">
                                        <form action="process_edit.php" method="post">
                                            <input type="hidden" name="idd" value="<?= $i ?>">
                                            <button type="submit" class="btn-icon btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                        </form>

                                        <form action="delete.php" method="post" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $i ?>">
                                            <button type="submit" class="btn-icon btn-delete">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>