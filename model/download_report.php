<?php
include_once "../config/Database.php";

class report extends database{
    public function genrateReport($start_date , $end_date){
        
    
$sql = "SELECT * FROM product_test 
        WHERE testing_date BETWEEN '$start_date' AND '$end_date'";
$result = $this->conn->query($sql);
return $result;
    }
}
?>