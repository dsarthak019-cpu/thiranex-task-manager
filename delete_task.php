

<?php
session_start();
header("Content-Type: application/json");

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Please login first."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed."]);
    exit;
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid task ID."]);
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "DELETE FROM tasks WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute() && $stmt->affected_rows === 1) {
    echo json_encode(["success" => true, "message" => "Task deleted successfully."]);
} else {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Task not found."]);
}

$stmt->close();
$conn->close();
?>
