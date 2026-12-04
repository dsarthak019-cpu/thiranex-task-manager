

<?php
session_start();
header("Content-Type: application/json");

require_once "../config/database.php";

// Check user authentication
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please login first."
    ]);
    exit;
}

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

// Receive task details
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$status = $_POST["status"] ?? "";
$due_date = trim($_POST["due_date"] ?? "");

// Validate task details
$allowed_status = ["Pending", "In Progress", "Completed"];

if (!$id || $title === "" || !in_array($status, $allowed_status, true)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid task details."
    ]);
    exit;
}

// Validate due date
if ($due_date !== "") {
    $date = DateTime::createFromFormat("!Y-m-d", $due_date);

    if (!$date || $date->format("Y-m-d") !== $due_date) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid due date."
        ]);
        exit;
    }
} else {
    $due_date = null;
}

// Update only the logged-in user's task
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "UPDATE tasks
     SET title = ?, description = ?, status = ?, due_date = ?
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param(
    "ssssii",
    $title,
    $description,
    $status,
    $due_date,
    $id,
    $user_id
);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Task updated successfully."
        ]);
    } else {
        // Check whether task exists and belongs to this user
        $check = $conn->prepare(
            "SELECT id FROM tasks WHERE id = ? AND user_id = ?"
        );

        $check->bind_param("ii", $id, $user_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "No changes were necessary."
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Task not found."
            ]);
        }

        $check->close();
    }

} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update task."
    ]);
}

$stmt->close();
$conn->close();
?>
