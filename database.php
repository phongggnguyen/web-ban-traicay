<?php
class Database {
    public $host = DB_HOST;
    public $user = DB_USER;
    public $pass = DB_PASS;
    public $dbname = DB_NAME;


    public $link;
    public $error;

    


    public function __construct(){
        $this->connectDB();
    }

    //chinh sua connectDB
    // private function connectDB(){
    //     $this->link = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
    //     if($this->link){
    //         $this->error = "Connection fail".$this->link->connect_error;
    //         return false;
    //     }
    // }
    //chinh sua connectDB
    private function connectDB(){
        $this->link = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->link->connect_error){
            $this->error = "Connection fail: " . $this->link->connect_error;
            return false;
        }
        return true;
    }

    //phuong thuc kiem tra ket noi
    public function getConnection() {
        return $this->link;
    }

    //phương thức prepare
    public function prepare($query) {
        return $this->link->prepare($query);
    }

    //tìm kiếm
    public function escapeString($string) {
        return $this->link->real_escape_string($string);
    }

    

    // public function select($query){
    //     $result = $this->link->query($query) or die($this->link->error.__LINE__);
    //     if($result->num_rows > 0) {
    //         return $result;
    //     }else {
    //         return false;
    //     }
    // }

    // cập nhật select
    // public function select($query, $params = []){
    //     $stmt = $this->prepare($query);
        
    //     if (!empty($params)) {
    //         $types = str_repeat('s', count($params)); // Assume all parameters are strings
    //         $stmt->bind_param($types, ...$params);
    //     }
        
    //     $stmt->execute();
    //     $result = $stmt->get_result();
        
    //     if($result->num_rows > 0) {
    //         return $result;
    //     } else {
    //         return false;
    //     }
    // }

    // Cập nhật select lần2
    public function select($query, $params = []) {
        $stmt = $this->prepare($query);
        
        if ($stmt === false) {
            $this->error = "Prepare failed: " . $this->link->error;
            return false;
        }
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params)); // Assume all parameters are strings
            $stmt->bind_param($types, ...$params);
        }
        
        if (!$stmt->execute()) {
            $this->error = "Execute failed: " . $stmt->error;
            return false;
        }
        
        $result = $stmt->get_result();
        
        if ($result === false) {
            $this->error = "Get result failed: " . $stmt->error;
            return false;
        }
        
        if ($result->num_rows > 0) {
            return $result;
        } else {
            return false;
        }
    }

    public function insert($query){
        $insert_row = $this->link->query($query) or die($this->link->error.__LINE__);
        if($insert_row) {
            return $insert_row;
        }else {
            return false;
        }
    }

    public function update($query){
        $update_row = $this->link->query($query) or die($this->link->error.__LINE__);
        if($update_row) {
            return $update_row;
        }else {
            return false;
        }
    }

    public function delete($query){
        $delete_row = $this->link->query($query) or die($this->link->error.__LINE__);
        if($delete_row) {
            return $delete_row;
        }else {
            return false;
        }
    }

    // Overview statistics
    function safeQuery($db, $query, $default = null) {
        $result = $db->select($query);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return $default;
    }
    
}

?>