<?php
include_once '../model/user.php';

$userObj = new User();
if($userObj->logout()) {
    header("Location: ../view/index.php");
    exit();
}
?>