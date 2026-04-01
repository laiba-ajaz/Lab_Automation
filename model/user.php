<?php
include_once '../config/Database.php';

class User extends Database {

    // Fetch all users from the existing table
    public function getAllUsers() {
        $query = "SELECT id, name, email, role, created_at FROM users";
        $result = $this->conn->query($query);

        $users = [];
        if($result){
            while($row = $result->fetch_assoc()){
                $users[] = $row;
            }
        }
        return $users; 
    }
  

    public function updateUserProfile($id, $name, $email) {
        $query = "UPDATE users SET name = '$name', email = '$email' WHERE id = $id";
        return $this->conn->query($query);
    }

    public function updateUserRole($id, $role) {
    $query = "UPDATE users SET role = '$role' WHERE id = $id";
    return $this->conn->query($query);
    }

    public function deleteUser($id) {
        $query = "DELETE FROM users WHERE id = '$id'";
        $result = $this->conn->query($query);
        return $result;
    }
   
    public function userCount(){
    $query = "SELECT COUNT(id) AS total FROM users";
    $result = $this->conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}




 public function pendingtestcount(){
    $query = "SELECT COUNT(id) AS total FROM product_test WHERE status = 'pending'";
    $result = $this->conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}


public function completedtestcount(){
    $query = "SELECT COUNT(id) AS total FROM product_test WHERE status = 'completed'";
    $result = $this->conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}

public function failedtestcount(){
    $query = "SELECT COUNT(id) AS total FROM product_test WHERE status = 'failed'";
    $result = $this->conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}

public function getProfile($user_id) {
        $sql = "SELECT id, name, email, role FROM users WHERE id = '$user_id'";
        $result = $this->conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc(); 
        }
        return null;
    }

    public function recenttest(){
        $sql = "SELECT testing_type , tester_name , created_at , status FROM product_test  ORDER BY created_at DESC LIMIT 5";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function stafftest(){
         $sql = "  SELECT   users.name AS tester_name, COUNT(product_test.id) AS total_tests FROM product_test JOIN users ON users.id = product_test.tester_id GROUP BY product_test.tester_id
    ";
        $result = $this->conn->query($sql);
        return $result;
    }




 public function logout() {
    session_start();
    session_unset(); 
    session_destroy(); 
    return true;
}   

}
?>
