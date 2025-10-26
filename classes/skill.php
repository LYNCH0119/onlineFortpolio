<?php
class Skill {
    private $conn;
    private $table = "skills";

    public $id;
    public $skill_name;
    public $level;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getSkills() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function addSkill() {
        $query = "INSERT INTO " . $this->table . " (skill_name, level) VALUES (:skill_name, :level)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":skill_name", $this->skill_name);
        $stmt->bindParam(":level", $this->level);
        return $stmt->execute();
    }

    public function updateSkill() {
        $query = "UPDATE " . $this->table . " SET skill_name=:skill_name, level=:level WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":skill_name", $this->skill_name);
        $stmt->bindParam(":level", $this->level);
        return $stmt->execute();
    }

    public function deleteSkill() {
        $query = "DELETE FROM " . $this->table . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
