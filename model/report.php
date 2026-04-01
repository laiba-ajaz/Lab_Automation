<?php
include_once '../config/Database.php';

class report extends database{
    public function generate_report($start_date , $end_date){
          $sql = "SELECT product_id, product_name, testing_type, test_result, testing_date 
        FROM product_test 
        WHERE testing_date BETWEEN '$start_date' AND '$end_date'";


          $res =$this->conn->query($sql);
          return $res;

    }
}

?>