<?php
header("Content-Type: application/json");
include_once "../database.php";
include_once "../classes/Skill.php";

$database = new Database();
$db = $database->connect();
$skill = new Skill($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'read':
        $stmt = $skill->getSkills();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;
    case 'add':
        $data = json_decode(file_get_contents("php://input"));
        $skill->skill_name = $data->skill_name;
        $skill->level = $data->level;
        echo json_encode(["message" => $skill->addSkill() ? "Skill added." : "Failed to add."]);
        break;
    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        $skill->id = $data->id;
        $skill->skill_name = $data->skill_name;
        $skill->level = $data->level;
        echo json_encode(["message" => $skill->updateSkill() ? "Skill updated." : "Failed to update."]);
        break;
    case 'delete':
        $data = json_decode(file_get_contents("php://input"));
        $skill->id = $data->id;
        echo json_encode(["message" => $skill->deleteSkill() ? "Skill deleted." : "Failed to delete."]);
        break;
    default:
        echo json_encode(["message" => "No action specified."]);
}
?>
