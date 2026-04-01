<?php
session_start();
include_once '../model/user.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userObj = new User(); 
$userData = $userObj->getProfile($_SESSION['user_id']);

if ($userData) {
    $fullName = $userData['name'];
    $email    = $userData['email'];
    $userID   = $userData['id'];
    $role     = $userData['role'];
} else {
    die("User data not found!");
}
?>