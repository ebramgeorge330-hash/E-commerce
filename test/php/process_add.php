<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add'])) {
    $_SESSION['products'][] = [
        "name" => $_POST['product_name'],
        "category" => $_POST['category'],
        "brand" => $_POST['brand'],
        "price" => $_POST['price'],
        "stock" => $_POST['stock'],
        "product_image" => $_POST['product_image'],
        "description" => $_POST['description'],
        "add" => $_POST['add']
    ];

    header("LOcation: admin.php");
    exit;
}