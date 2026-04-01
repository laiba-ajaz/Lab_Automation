<?php
include_once '../config/Database.php';

class authentication extends Database{

    //  check email exists
    public function emailExists($email){
        $email = trim($email);
        $query = "SELECT id FROM users WHERE email = '$email'";
        $result = $this->conn->query($query);

        if($result && $result->num_rows > 0){
            return true;
        }
        return false;
    }

    // registration
    public function register($username, $email, $password){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return $this->conn->query(
            "INSERT INTO users (name, email, password)
             VALUES ('$username', '$email', '$hash')"
        );
    }

    // 🔐 login
    public function login($email, $password){
        $email = trim($email);
        $res = $this->conn->query("SELECT * FROM users WHERE email = '$email'");

        if($row = $res->fetch_assoc()){
            if(password_verify($password, $row['password'])){
                $_SESSION['user_id']  = $row['id'];
                $_SESSION['username'] = $row['name'];
                $_SESSION['useremail'] = $row['email'];
                $_SESSION['role']     = $row['role'];
                return true;
            }
        }
        return false;
    }
}
?>
