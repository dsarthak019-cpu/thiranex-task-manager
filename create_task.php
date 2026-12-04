

<?php
session_start();
header("Content-Type: application/json");

require_once "../config/database.php";

// Check authentication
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
$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$due_date = trim($_POST["due_date"] ?? "");

// Validate title
if ($title === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Task title is required."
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

// Get logged-in user
$user_id = $_SESSION["user_id"];

// Insert task into database
$stmt = $conn->prepare(
    "INSERT INTO tasks (user_id, title, description, due_date)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "isss",
    $user_id,
    $title,
    $description,
    $due_date
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Task created successfully.",
        "task_id" => $stmt->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to create task."
    ]);
}

$stmt->close();
$conn->close();
?>
