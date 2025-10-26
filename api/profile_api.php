<?php
header("Content-Type: application/json");
include_once "../database.php";
include_once "../classes/Profile.php";

$database = new Database();
$db = $database->connect();
$profile = new Profile($db);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'read':
        $stmt = $profile->getProfiles();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
        break;

    case 'add':
        $data = json_decode(file_get_contents("php://input"));
        $profile->name = $data->name;
        $profile->email = $data->email;
        $profile->bio = $data->bio;
        echo json_encode(["message" => $profile->addProfile() ? "Profile added." : "Failed to add."]);
        break;

    case 'update':
        $data = json_decode(file_get_contents("php://input"));
        $profile->id = $data->id;
        $profile->name = $data->name;
        $profile->email = $data->email;
        $profile->bio = $data->bio;
        echo json_encode(["message" => $profile->updateProfile() ? "Profile updated." : "Update failed."]);
        break;

    case 'delete':
        $data = json_decode(file_get_contents("php://input"));
        $profile->id = $data->id;
        echo json_encode(["message" => $profile->deleteProfile() ? "Profile deleted." : "Delete failed."]);
        break;

    default:
        echo json_encode(["message" => "No action specified."]);
        break;
}
?>
