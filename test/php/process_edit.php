<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $_SESSION['id'] = $_POST["idd"];
    header("Location: edit.php");
    exit;
}