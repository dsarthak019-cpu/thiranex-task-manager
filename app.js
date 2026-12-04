

const taskForm = document.getElementById("taskForm");
const taskList = document.getElementById("taskList");
const taskMessage = document.getElementById("taskMessage");
const formMessage = document.getElementById("formMessage");

async function loadTasks() {
    taskMessage.textContent = "Loading tasks...";
    taskList.replaceChildren();

    try {
        const response = await fetch("api/get_tasks.php");
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Unable to load tasks.");
        }

        if (data.tasks.length === 0) {
            taskMessage.textContent = "No tasks yet. Create your first task!";
            return;
        }

        taskMessage.textContent = "";

        data.tasks.forEach(task => {
            const card = document.createElement("div");
            card.className = "task-card";

            const title = document.createElement("h3");
            title.textContent = task.title;

            const description = document.createElement("p");
            description.textContent = task.description || "No description";

            const status = document.createElement("span");
            status.className = "task-status";
            status.textContent = task.status;

            const dueDate = document.createElement("p");
            dueDate.textContent = "Due date: " + (task.due_date || "Not set");

            const actions = document.createElement("div");
            actions.className = "task-actions";

            const editBtn = document.createElement("button");
            editBtn.textContent = "Edit";
            editBtn.type = "button";
            editBtn.addEventListener("click", () => editTask(task));

            const deleteBtn = document.createElement("button");
            deleteBtn.textContent = "Delete";
            deleteBtn.type = "button";
            deleteBtn.className = "delete-btn";
            deleteBtn.addEventListener("click", () => deleteTask(task.id));

            actions.append(editBtn, deleteBtn);
            card.append(title, description, status, dueDate, actions);
            taskList.appendChild(card);
        });

    } catch (error) {
        taskMessage.textContent = error.message;
    }
}

taskForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const formData = new FormData(taskForm);

    try {
        const response = await fetch("api/create_task.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Task creation failed.");
        }

        formMessage.hidden = false;
        formMessage.textContent = data.message;
        taskForm.reset();

        await loadTasks();

    } catch (error) {
        formMessage.hidden = false;
        formMessage.textContent = error.message;
    }
});

async function editTask(task) {
    const title = prompt("Enter task title:", task.title);
    if (title === null) return;

    if (!title.trim()) {
        alert("Task title cannot be empty.");
        return;
    }

    const description = prompt("Enter description:", task.description || "");
    if (description === null) return;

    const status = prompt(
        "Enter status: Pending, In Progress, or Completed",
        task.status
    );

    if (status === null) return;

    if (!["Pending", "In Progress", "Completed"].includes(status)) {
        alert("Invalid status.");
        return;
    }

    const dueDate = prompt("Enter due date (YYYY-MM-DD), or leave blank:", task.due_date || "");
    if (dueDate === null) return;

    const formData = new FormData();
    formData.append("id", task.id);
    formData.append("title", title.trim());
    formData.append("description", description);
    formData.append("status", status);
    formData.append("due_date", dueDate);

    try {
        const response = await fetch("api/update_task.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Update failed.");
        }

        alert(data.message);
        await loadTasks();

    } catch (error) {
        alert(error.message);
    }
}

async function deleteTask(id) {
    if (!confirm("Are you sure you want to delete this task?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);

    try {
        const response = await fetch("api/delete_task.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Delete failed.");
        }

        alert(data.message);
        await loadTasks();

    } catch (error) {
        alert(error.message);
    }
}

document.getElementById("refreshBtn").addEventListener("click", loadTasks);

loadTasks();
