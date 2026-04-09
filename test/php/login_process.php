<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['login'])) {
    $_SESSION['users'] = [
        "email" => $_POST['email'],
        "password" => $_POST['password'],
    ];
    $_SESSION['admin'] = [
        "email" => "ebramgoergefoaad@gmail.com",
        "password" => "1234"
    ];

    if (
        $_POST['email'] === $_SESSION['admin']['email']
        && $_POST['password'] === $_SESSION['admin']['password']
    ) {

        header('Location: admin.php');
        exit;
    }
    $auth = false;
    $index = null;
    // authentication if is realy user or not 
    foreach ($_SESSION['createuser'] as $i => $person) {
        if ($person['email'] === $_SESSION['users']['email'] && $person['password'] === $_SESSION['users']['password']) {
            $_SESSION['user'] = $person;
            $index = $i;
            $auth = true;
        }
    }

    if ($auth) {
        // authentication if is user 
        header('location: users.php');
        exit;

    } else {
        $_SESSION['error'] = "الإيميل أو كلمة المرور غير صحيحة";
        header('Location: Login.php');
        exit;
    }

}



