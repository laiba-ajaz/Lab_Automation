<?php
include_once '../config/Database.php';

class ProductTest extends Database {

    // Generate 12-digit Testing ID
    public function generateTestingID() {
        $numbers = '0123456789';
        $id = '';
        for ($i = 0; $i < 12; $i++) {
            $id .= $numbers[rand(0, 9)];
        }
        return $id;
    }

    // Insert product test
  public function product_test(
    $testing_id, $product_id, $product_code, $product_name,
    $product_type, $product_category, $manufacturer,
    $tester_id, $tester_name,
    $testing_type, $test_cycle, $testing_date,
    $test_result, $remarks,
    $status = 'pending'
) {
    $sql = "INSERT INTO product_test (
        testing_id, product_id, product_code, product_name,product_type, product_category, manufacturer,tester_id, tester_name,testing_type, test_cycle, testing_date, test_result, remarks, status ) VALUES (
        '$testing_id', '$product_id', '$product_code', '$product_name','$product_type', '$product_category', '$manufacturer','$tester_id', '$tester_name','$testing_type', '$test_cycle', '$testing_date','$test_result', '$remarks', '$status' )";

    if (!$this->conn->query($sql)) {
        die("SQL Error: " . $this->conn->error);
    }
}

     public function getUserTests($user_id) {
      $sql = "SELECT * FROM product_test WHERE tester_id = '$user_id' ORDER BY testing_id DESC";       
        return $this->conn->query($sql);
    }
    //delete test
     public function delete_test($testing_id, $user_id) {
    $sql = "DELETE FROM product_test WHERE testing_id = '$testing_id' AND tester_id = '$user_id'";
    return $this->conn->query($sql);
}
   //update test 
public function updateTestStatus($id , $status){
   $sql = "UPDATE product_test SET status = '$status' WHERE  id = '$id'";
   return $this->conn->query($sql);
}

}
?>