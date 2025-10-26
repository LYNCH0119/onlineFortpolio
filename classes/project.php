<?php
class Project {
    private $conn;
    private $table = "projects";

    public $id;
    public $title;
    public $description;
    public $link;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProjects() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function addProject() {
        $query = "INSERT INTO " . $this->table . " (title, description, link) VALUES (:title, :description, :link)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":link", $this->link);
        return $stmt->execute();
    }

    public function updateProject() {
        $query = "UPDATE " . $this->table . " SET title=:title, description=:description, link=:link WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":link", $this->link);
        return $stmt->execute();
    }

    public function deleteProject() {
        $query = "DELETE FROM " . $this->table . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
