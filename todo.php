<?php
// ---------------- DATABASE CONNECTION ----------------
$host = "localhost";
$user = "root";
$pass = "";
$db   = "todo_app";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------------- CRUD ACTIONS ----------------
$action = $_GET['action'] ?? '';
if ($action === 'add' && !empty($_POST['task'])) {
    $task = $conn->real_escape_string($_POST['task']);
    $conn->query("INSERT INTO tasks (task) VALUES ('$task')");
    exit;
}
if ($action === 'toggle' && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $conn->query("UPDATE tasks SET completed = 1 - completed WHERE id = $id");
    exit;
}
if ($action === 'delete' && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $conn->query("DELETE FROM tasks WHERE id = $id");
    exit;
}

// ---------------- FETCH TASKS ----------------
$result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .completed { text-decoration: line-through; color: gray; }
        ul { list-style: none; padding: 0; }
        li { margin: 8px 0; display: flex; justify-content: space-between; }
        button { margin-left: 10px; }
        #searchInput { margin-top: 10px; width: 200px; }
    </style>
</head>
<body>
    <h2>My To-Do List</h2>

    <!-- Add Task -->
    <input type="text" id="taskInput" placeholder="Enter new task">
    <button onclick="addTask()">Add Task</button>

    <!-- Search -->
    <br><br>
    <input type="text" id="searchInput" placeholder="Search tasks..." onkeyup="searchTasks()">

    <!-- Task List -->
    <ul id="taskList">
        <?php foreach ($tasks as $task): ?>
            <li data-id="<?= $task['id'] ?>">
                <span class="<?= $task['completed'] ? 'completed' : '' ?>">
                    <?= htmlspecialchars($task['task']) ?>
                </span>
                <div>
                    <button onclick="toggleTask(<?= $task['id'] ?>)">✔</button>
                    <button onclick="deleteTask(<?= $task['id'] ?>)">✖</button>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <script>
        async function addTask() {
            const task = document.getElementById('taskInput').value;
            if (!task) return;
            await fetch('todo.php?action=add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'task=' + encodeURIComponent(task)
            });
            location.reload();
        }

        async function toggleTask(id) {
            await fetch('todo.php?action=toggle&id=' + id);
            location.reload();
        }

        async function deleteTask(id) {
            await fetch('todo.php?action=delete&id=' + id);
            location.reload();
        }

        // Search without reload
        function searchTasks() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const tasks = document.querySelectorAll('#taskList li');
            tasks.forEach(task => {
                const text = task.querySelector('span').innerText.toLowerCase();
                task.style.display = text.includes(input) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>
