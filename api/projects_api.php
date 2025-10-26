<?php
header("Content-Type: application/json");
include_once "../database.php";
include_once "../classes/Project.php";

$database = new Database();
$db = $database->connect();
$project = new Project($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'read':
        $stmt = $project->getProjects();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;
    case 'add':
        $data = json_decode(file_get_contents("php://input"));
        $project->title = $data->title;
        $project->description = $data->description;
        $project->link = $data->link;
        echo json_encode(["message" => $project->addProject() ? "Project added." : "Failed to add."]);
        break;
    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        $project->id = $data->id;
        $project->title = $data->title;
        $project->description = $data->description;
        $project->link = $data->link;
        echo json_encode(["message" => $project->updateProject() ? "Project updated." : "Failed to update."]);
        break;
    case 'delete':
        $data = json_decode(file_get_contents("php://input"));
        $project->id = $data->id;
        echo json_encode(["message" => $project->deleteProject() ? "Project deleted." : "Failed to delete."]);
        break;
    default:
        echo json_encode(["message" => "No action specified."]);
}
?>
