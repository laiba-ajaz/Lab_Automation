<?php
include_once '../model/authentication.php';
session_start();

$user = new authentication();

if(!empty($_POST['email']) && !empty($_POST['password'])){

    if($user->login($_POST['email'], $_POST['password'])){

    
        if($_SESSION['role'] == 'staff'){
            header('Location: ../view/staff_home.php');
        }
        else if($_SESSION['role'] == 'admin'){
            header('Location: ../view/admin_dashboard.php');
        }
        exit;

    } else {
        setcookie('error', "Invalid Email or Password", time() + 5, '/');
        header('Location: ../view/index.php');
        exit;
    }
}
?>