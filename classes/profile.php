<?php
class Profile {
    private $conn;
    private $table = "profile";

    public $id;
    public $name;
    public $email;
    public $bio;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProfiles() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function addProfile() {
        $query = "INSERT INTO " . $this->table . " (name, email, bio) VALUES (:name, :email, :bio)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":bio", $this->bio);
        return $stmt->execute();
    }

    public function updateProfile() {
        $query = "UPDATE " . $this->table . " SET name=:name, email=:email, bio=:bio WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":bio", $this->bio);
        return $stmt->execute();
    }

    public function deleteProfile() {
        $query = "DELETE FROM " . $this->table . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
