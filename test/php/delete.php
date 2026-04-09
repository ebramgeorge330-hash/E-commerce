<?php
session_start();

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    unset($_SESSION['products'][$id]);

    $_SESSION['products'] = array_values($_SESSION['products']);
}

header("Location: admin.php");
exit;