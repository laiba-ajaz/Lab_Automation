<?php
include_once '../model/authentication.php';

$user = new authentication();

if(
    !empty($_POST['username']) &&
    !empty($_POST['email']) &&
    !empty($_POST['password']) &&
    !empty($_POST['confirm_password'])
){

    if($_POST['password'] !== $_POST['confirm_password']){
        setcookie('error', "Passwords do not match", time()+5, '/');
        header('location: ../view/signup.php');
        exit;
    }

    // ✅ EMAIL CHECK USING OOP METHOD
    if($user->emailExists($_POST['email'])){
        setcookie('error', "Email already exists", time()+5, '/');
        header('location: ../view/signup.php');
        exit;
    }

    // register user
    $user->register($_POST['username'], $_POST['email'], $_POST['password']);
    setcookie('success', "Registration successful. Please login.", time()+5, '/');
    header('location: ../view/index.php');
    exit;

}else{
    setcookie('error', "Please fill all required fields", time()+5, '/');
    header('location: ../view/signup.php');
    exit;
}
?>
