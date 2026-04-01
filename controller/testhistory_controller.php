<?php
session_start();
   
include_once '../model/testhistory_model.php';


$testhistory = new testHistory();

$history = $testhistory->history();
// include '../view/testhistory.php';



//update test history 
if(isset($_POST['update'])){
  $testing_id  = $_POST['testing_id']; 
  $product_code = $_POST['product_code'];
  $product_name = $_POST['product_name'];
  $testing_type = $_POST['testing_type'];
  $status = $_POST['status'];
  

  $updatetest = $testhistory->update_testhistory($testing_id,$product_code, $product_name, $testing_type, $status);
  header("Location: ../view/testhistory.php");
  exit;
}


//delete test history
if (isset($_POST['delete'])) {
    $id = $_POST['testing_id']; 
    $dlttest = $testhistory->deleteTestRecord($id);

    if ($dlttest) {
        header("Location: ../view/testhistory.php?status=deleted");
    } else {
        header("Location: ../view/testhistory.php?status=error");
    }
}

?>