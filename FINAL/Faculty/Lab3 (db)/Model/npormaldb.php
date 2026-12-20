<?php 

class Database{
    private $host = "localhost"; 
    private $user = "root";
    private $pass = "";
    private $dbname = "GGs";
    private $conn; 

    public function __construct(){
        $this->conn = new mysqli ($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error){
            die ("Db failed or sth");
        }
        else{
            $this->conn->set_charset("utf8mb4");
        }
    }   

    public function __destruct(){
        if ($this->conn){
            this->conn->close();
        }
    }

    public function userExist($username, $email, $phone){
        $sql = "SELECT id FROM users WHERE username = ? OR email = ? OR phone = ?"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $phone);        
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0
        $stmt->close();

        return $exist; 
        }   

    public function createUser($name, $phone, $email, $username, $password){
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, phone, email, username, passoword) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $phone, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success; 

    }

    public function loginUser($UserName, $Password){
        $sql = "SELECT id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($Password, $user["password"])){
            return $user;
        }
        else {
            reutrn null; 
        }
    }
        

}

?>