<?php
header("Content-Type: application/json");
require_once "../config/database.php";
require_once "../models/User.php";

$db = new Database();
$conn = $db->connect();
$user = new User($conn);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // GET (Ambil semua atau by ID)
    case 'GET':
        if (isset($_GET['id'])) {
            $user->id = $_GET['id'];
            $data = $user->getById()->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data);
        } else {
            $stmt = $user->getAll();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data);
        }
        break;

    // POST (Create)
    case 'POST':
        $input = json_decode(file_get_contents("php://input"));

        $user->username = $input->username;
        $user->email = $input->email;
        $user->password = password_hash($input->password, PASSWORD_DEFAULT);

        if ($user->create()) {
            echo json_encode(["message" => "User created"]);
        } else {
            echo json_encode(["message" => "Failed"]);
        }
        break;

    // PUT (Update)
    case 'PUT':
        $input = json_decode(file_get_contents("php://input"));

        $user->id = $input->id;
        $user->username = $input->username;
        $user->email = $input->email;
        $user->password = password_hash($input->password, PASSWORD_DEFAULT);

        if ($user->update()) {
            echo json_encode(["message" => "User updated"]);
        } else {
            echo json_encode(["message" => "Failed"]);
        }
        break;

    // DELETE
    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"));

        $user->id = $input->id;

        if ($user->delete()) {
            echo json_encode(["message" => "User deleted"]);
        } else {
            echo json_encode(["message" => "Failed"]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
}
?>
