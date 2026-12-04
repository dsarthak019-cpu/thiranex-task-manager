
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <header class="dashboard-header">
        <div>
            <h1>Task Manager</h1>
            <p>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</p>
        </div>
        <a class="logout-btn" href="auth/logout.php">Logout</a>
    </header>

    <section class="task-form-card">
        <h2>Create New Task</h2>

        <form id="taskForm">
            <label>Task Title</label>
            <input type="text" name="title" placeholder="Enter task title" required>

            <label>Description</label>
            <textarea name="description" placeholder="Enter task description"></textarea>

            <label>Due Date</label>
            <input type="date" name="due_date">

            <button type="submit">Add Task</button>
        </form>

        <p id="formMessage" class="message" hidden></p>
    </section>

    <section class="tasks-section">
        <div class="tasks-heading">
            <h2>My Tasks</h2>
            <button type="button" id="refreshBtn" class="refresh-btn">Refresh</button>
        </div>

        <p id="taskMessage">Loading tasks...</p>
        <div id="taskList" class="task-list"></div>
    </section>

</div>

<script src="assets/js/app.js"></script>
</body>
</html>
