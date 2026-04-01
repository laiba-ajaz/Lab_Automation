<?php
 include_once '../config/Database.php';

 class testHistory extends database{
    public function history(){
        $sql = "SELECT product_test.testing_id,product_test.product_code,product_test.product_name ,product_test.testing_type , product_test.status , product_test.tester_name FROM product_test "; 
         $res = $this->conn->query($sql);
        return $res;
    }

    public function update_testhistory($testing_id,$product_code, $product_name, $testing_type, $status){
        $sql = "UPDATE product_test SET product_code = '$product_code' , product_name = '$product_name' , testing_type = '$testing_type' , status = '$status' WHERE testing_id = '$testing_id' ";
        $res = $this->conn->query($sql);
        return $res;
    }


      public function deleteTestRecord($id) {
      $sql = "DELETE FROM product_test WHERE testing_id = '$id'";
      $res = $this->conn->query($sql);
      return $res;
    }
}
?>