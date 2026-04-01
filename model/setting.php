<?php
  
include_once '../config/Database.php';

class updatesetting extends database{
    public function settingUpdate( $id, $name , $email){
        $sql = "UPDATE users SET name = '$name' , email = '$email' WHERE id = '$id'";
        $result = $this->conn->query($sql);
        return $result;
    }


    public function getPassword($id){
    $sql = "SELECT password FROM users WHERE id = '$id'";
    $result = $this->conn->query($sql);
    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();
        return $row['password'];
    }
    return null;
}


      public function updatePassword($id, $hash) {
        $sql = "UPDATE users SET password = '$hash' WHERE id = $id";
        $result  = $this->conn->query($sql);
        return $result;
        
    }
}

?>