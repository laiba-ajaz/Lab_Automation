<?php
include_once '../config/Database.php';

class TotalTests extends Database {
    
    public function searchRequests($searchQuery = "", $statusFilter = "") {

        $sql = "SELECT * FROM test_requests WHERE 1=1";
        
        if (!empty($searchQuery)) {
            $sql .= " AND (product_id LIKE '%$searchQuery%' OR testing_id LIKE '%$searchQuery%')";
        }
        
        if (!empty($statusFilter)) {
            $sql .= " AND status = '$statusFilter'";
        }

        $result = $this->conn->query($sql);
        $requests = [];
        
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $requests[] = $row;
            }
        }
        return $requests;
    }
public function addTestRequest($data) {
    $testing_id = $data['testing_id'];
    $product_id = $data['product_id'];
    $p_type = $data['product_type'];
    $t_type = $data['testing_type'];
    $tester = $data['tester_name'];
    $remarks = $data['remarks'];

    $sql = "INSERT INTO test_requests (testing_id, product_id, product_type, testing_type, tester_name, status, detailed_remarks) 
            VALUES ('$testing_id', '$product_id', '$p_type', '$t_type', '$tester', 'Pending', '$remarks')";
    
    return $this->conn->query($sql);
}
}
?>