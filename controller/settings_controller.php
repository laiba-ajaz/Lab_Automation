<?php
session_start();
include_once '../model/setting.php';

$updatedprofile = new updatesetting();

if(isset($_POST['update_profile'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];


 $updatedProfile = $updatedprofile->settingUpdate( $id ,$name , $email);
 
 
    if($updatedProfile){
        
        $_SESSION['username']  = $name;
        $_SESSION['useremail'] = $email;

        header("Location: ../view/setting.php");
        exit;
    } else {
        echo "Update failed!";
    }

}



if(isset($_POST['update_password'])) {
    $id = $_POST['id'];
    $currentPass = $_POST['current_password'];
    $newPass = $_POST['new_password'];
    $confirmPass = $_POST['confirm_password'];

    $passwordHash = $updatedprofile->getPassword($id); 

    // Verify current password
    if(password_verify($currentPass, $passwordHash)) {

        // Check new password confirmation
        if($newPass === $confirmPass) {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $updatedprofile->updatePassword($id, $newHash);

            // Success message
            $_SESSION['success_msg'] = "Password updated successfully!";
        } else {
            $_SESSION['error_msg'] = "New password and confirm password do not match!";
        }

    } else {
        $_SESSION['error_msg'] = "Current password is incorrect!";
    }

    // Redirect back to settings page
    header("Location: ../view/setting.php");
    exit();
}

?>