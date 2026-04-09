<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['signup'])) {

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $_SESSION['error'] = "كلمة المرور غير متطابقة";
        header('Location: Signup.php');
        exit;
    }

    $_SESSION['createuser'][] = [
        "name" => $_POST['fullname'],
        "email" => $_POST['email'],
        "password" => $_POST['password']
    ];

    header('Location: Login.php');
    exit;
}