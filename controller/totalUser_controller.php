<?php
session_start();
include_once '../model/User.php';


$userModel = new User();
$users = $userModel->getAllUsers(); 


// update logic
if (isset($_POST['update'])) {
    $target_user_id = $_POST['user_id']; 
    $current_admin_id = $_SESSION['user_id'];
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = isset($_POST['role']) ? $_POST['role'] : 'admin';

    if ($target_user_id == $current_admin_id) {
        $userModel->updateUserProfile($target_user_id, $name, $email);
    } else {
        $userModel->updateUserRole($target_user_id, $role);
    }

    header("Location: ../view/totalUsers.php?msg=updated");
    exit;
}

//  delete
if (isset($_POST['delete'])) {
    $user_id = $_POST['user_id'];
    
    $deleteuser = $userModel->deleteUser($user_id); 
    
    if ($deleteuser) {
        header("Location: ../view/totalUsers.php?msg=deleted");
    } else {
        header("Location: ../view/totalUsers.php?msg=error");
    }
    exit;
}

$totaluserscount = $userModel->userCount();





$totalpendingtestcount = $userModel->pendingtestcount();


$completedtestcount = $userModel->completedtestcount();


$failedtestcount = $userModel->failedtestcount();

$recenttest = $userModel->recenttest();

//staff test count 
$testcount = $userModel->stafftest();

$testerNames = [];
$testCounts  = [];

if($testcount && $testcount->num_rows > 0){
    while($row = $testcount->fetch_assoc()){
        $testerNames[] = $row['tester_name'];
        $testCounts[]  = $row['total_tests'];
    }
}

?>
