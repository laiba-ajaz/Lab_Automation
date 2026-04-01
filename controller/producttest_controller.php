<?php
session_start();

include_once '../model/product_test.php';

$productTest = new ProductTest();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_save'])) {

    $testing_id       = $_POST['testing_id'];   
    $product_id       = $_POST['product_id'];
    $product_code     = $_POST['product_code'];
    $product_name     = $_POST['product_name'];
    $product_type     = $_POST['product_type'];
    $product_category = $_POST['product_category'];
    $manufacturer     = $_POST['manufacturer'];
    $tester_id   = $_POST['tester_id'];
    $tester_name     = $_POST['tester_name'];
    $testing_type     = $_POST['testing_type'];
   $test_cycle     = $_POST['test_cycle'];
    $testing_date     = $_POST['testing_date'];
    $test_result      = $_POST['test_result']; 
    $remarks          = $_POST['remarks'];

    // Admin vs Staff handling
    $status   = ($_SESSION['role'] == 'admin') ? $_POST['status'] : 'pending';

    $productTest->product_test(
        $testing_id,       
        $product_id,
        $product_code,
        $product_name,
        $product_type,
        $product_category,
        $manufacturer,
        $tester_id ,
        $tester_name,
        $testing_type,
        $test_cycle,  
        $testing_date,
        $test_result,
        $remarks,
        $status
        
    );

    // Redirect based on role
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../view/admin_dashboard.php");
    } else {
        header("Location: ../view/staff_home.php");
    }
    exit();
    }

   if (isset($_GET['delete_id'])) {
    $testing_id = $_GET['delete_id'];
    $user_id = $_SESSION['user_id'];

    $res = $productTest->delete_test($testing_id, $user_id);

    if ($res) {
        header("Location: ../view/my_test.php?msg=deleted");
        exit();
    } else {
        echo "Delete failed:= " . $productTest->conn->error;
        exit();
    }
}

if(isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $productTest->updateTestStatus($id, $status);

    header("Location: ../view/my_test.php");
}


?>