<?php
require_once 'database.php';

class student{
    private $conn;
    private $table = 'students';

    public function __construct(){
        $database = new Database();
        $this->conn = $database->conn;
    }

    public function create ($firstname, $lastname, $age, $gender, $course){
        $sql = "INSERT INTO " . $this->table . "(firstname, lastname, age, gender, course) VALUES (:firstname, :lastname, :age, :gender, :course)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['firstname' => $firstname, 'lastname' => $lastname, 'age' => $age, 'gender' => $gender, 'course' => $gender]);

    }

    public function readAll() {
    $sql = "SELECT * FROM students"; 
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);


    }

    public function update ($id, $firstname, $lastname, $age, $gender, $course){
        $sql = "UPDATE " . $this->table . " SET      = :firstname, lastname = :lastname, age = :age, gender = :gender, course = :course WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute9(['id' => $id, 'firstname' => $firstname, 'lastname' => $lastname, 'age' => $age, 'gender' => $gender, 'course' => $course]);
    
    }

    public function delete($id){
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);

    }
    



}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>