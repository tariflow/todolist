<?php
include 'koneksi.php'; // Menghubungkan ke database

// Menangani penambahan tugas
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $priority = $_POST['priority'];
        $due_date = $_POST['due_date'];
        $status = $_POST['status'];

        $stmt = $conn->prepare("INSERT INTO tasks (title, description, priority, due_date, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $description, $priority, $due_date, $status);
        $stmt->execute();
        $stmt->close();
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['task_id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $priority = $_POST['priority'];
        $due_date = $_POST['due_date'];
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, priority=?, due_date=?, status=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $description, $priority, $due_date, $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Mengambil semua tugas
$result = $conn->query("SELECT * FROM tasks");
$tasks = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern To-Do List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Tambahkan CSS Anda di sini */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #9c1452 0%, #9c1452 100%);
            animation: gradientBG 15s ease infinite;
            background-size: 400% 400%;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            width: 90%;
            max-width: 600px;
            padding: 40px;
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }

        .back-home-container {
            text-align: center;
        }
        .back-home-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background-color: #b8185bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
        }

        .back-home-container {
            text-align: center;
        }
        .back-home-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background-color: #b8185bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
        }
        .container:hover {
            transform: translateY(-5px);
        }

        h1 {
            text-align: center;
            color: #b8185bff;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(250,250,250,0.8);
        }

        .form-control:hover {
            border-color: #4b091fff;
        }

        .form-control:focus {
            border-color: #b8185bff;
            outline: none;
            box-shadow: 0 0 5px rgba(108, 99, 255, 0.5);
        }

        .task-list {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .task-item {
            background: linear-gradient(to right, #ffffff, #f7f7ff);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            box-shadow: 0 3px 6px rgba(0,0,0,0.08), 0 3px 6px rgba(0,0,0,0.05);
            border-left: 5px solid #667eea;
        }

        .task-item:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .task-title {
            font-weight: bold;
            color: #333;
            font-size: 1.2rem;
        }

        .task-details {
            margin-top: 5px;
            font-size: 14px;
            color: #666;
        }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .btn-danger {
            background-color: #ff6b6b;
        }

        .btn-danger:hover {
            background-color: #ff4c4c;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .status {
            font-weight: bold;
            margin-top: 5px;
        }

        .status.completed {
            color: #28a745;
        }

        .status.pending {
            color: #ff6b6b;
        }

        .priority {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }

        .priority.high {
            background-color: #ff6b6b;
        }

        .priority.medium {
            background-color: #ffc107;
        }

        .priority.low {
            background-color: #28a745;
        }
        
        .btn-back {
            background-color: #b8185bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-back:hover {
            background-color: #9c1452;
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: #b8185bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background-color: #9c1452;
            transform: translateY(-2px);
        }

        @keyframes gradientBG {
            0% {background-position: 0% 50%}
            50% {background-position: 100% 50%}
            100% {background-position: 0% 50%}
        }

        .task-item.completed {
            transform: scale(0.98);
            opacity: 0.9;
            background: linear-gradient(to right, #f1f1f1, #e8e8e8);
        }

                    font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
        }
        .back-home-btn:hover {
            background-color: #3a5aef;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
        .back-home-btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .back-home-icon {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
    </style>
</head>
<body>
    <div class="container" id="task-container">
        <h1>To-Do List</h1>
        <form id="task-form" method="POST">
            <div class="form-group">
                <input type="text" name="title" class="form-control" placeholder="Task Name" required>
            </div>
            <div class="form-group">
                <textarea name="description" class="form-control" placeholder="Description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <select name="priority" class="form-control" required>
                    <option value="" disabled selected>Select Priority</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
            <div class="form-group">
                <input type="date" name="due_date" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <select name="status" class="form-control" required>
                    <option value="" disabled selected>Select Status</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <input type="hidden" name="action" value="add">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Task
            </button>
        </form>
        <div class="back-home-container">
        <button class="back-home-btn" id="backHomeBtn">
            <svg class="back-home-icon" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            Back to Home
        </button>
    <script>
        document.getElementById('backHomeBtn').addEventListener('click', function() {
            // You can replace '/' with your specific home page URL if needed
            window.location.href = 'index.php';
        });
    </script>


        <ul id="task-list" class="task-list">
            <?php foreach ($tasks as $task): ?>
                <li class="task-item" data-id="<?= $task['id'] ?>">
                    <div>
                        <span class="task-title"><?= $task['title'] ?></span>
                        <div class="task-details">
                            <p><?= $task['description'] ?></p>
                            <p>Due: <?= $task['due_date'] ?></p>
                            <p>Status: <span class="status <?= strtolower($task['status']) ?>"><?= $task['status'] ?></span></p>
                        </div>
                    </div>
                    <div class="task-actions">
                        <input type="checkbox" <?= $task['status'] == 'Completed' ? 'checked' : '' ?> onclick="completeTask(this)" />
                        <button class="btn btn-success" onclick="editTask(this)">Edit</button>
                        <button class="btn btn-danger" onclick="deleteTask(this)">Delete</button>
                    </div>
                    <span class="priority <?= strtolower($task['priority']) ?>"><?= $task['priority'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <script>
        // Menonaktifkan tombol submit setelah form dikirim
        document.getElementById('task-form').onsubmit = function() {
            this.querySelector('button[type="submit"]').disabled = true;
        };

        function completeTask(checkbox) {
            const taskItem = checkbox.parentElement.parentElement;
            const taskTitle = taskItem.querySelector('.task-title');
            const taskId = taskItem.getAttribute('data-id'); // Ambil ID tugas

            if (checkbox.checked) {
                taskTitle.style.textDecoration = 'line-through'; // Strike through the title
                taskItem.querySelector('.status').textContent = 'Completed';
                taskItem.querySelector('.status').className = 'status completed';

                // Update status di database
                updateTaskStatus(taskId, 'Completed');
            } else {
                taskTitle.style.textDecoration = 'none'; // Remove strike through
                taskItem.querySelector('.status').textContent = 'Pending';
                taskItem.querySelector('.status').className = 'status pending';

                // Update status di database
                updateTaskStatus(taskId, 'Pending');
            }
        }

        function updateTaskStatus(id, status) {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "update_task.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    console.log(xhr.responseText); // Log response from server
                }
            };
            xhr.send("id=" + id + "&status=" + status);
        }

        function editTask(button) {
            const taskItem = button.parentElement.parentElement;
            const title = taskItem.querySelector('.task-title').textContent;
            const description = taskItem.querySelector('.task-details p').textContent;
            const priority = taskItem.querySelector('.priority').textContent;
            const due_date = taskItem.querySelector('.task-details p:nth-child(2)').textContent.split(': ')[1];
            const status = taskItem.querySelector('.status').textContent;
            const id = taskItem.getAttribute('data-id');

            // Isi form dengan data tugas
            document.querySelector('input[name="title"]').value = title;
            document.querySelector('textarea[name="description"]').value = description;
            document.querySelector('select[name="priority"]').value = priority;
            document.querySelector('input[name="due_date"]').value = due_date;
            document.querySelector('select[name="status"]').value = status;

            // Ubah action menjadi update
            document.querySelector('input[name="action"]').value = 'update';
            document.querySelector('input[name="task_id"]').value = id; // Simpan ID tugas

            // Ubah tombol menjadi Update Task
            document.querySelector('.btn-primary').innerHTML = '<i class="fas fa-save"></i> Update Task';
        }

        function deleteTask(button) {
            const taskItem = button.parentElement.parentElement;
            const taskId = taskItem.getAttribute('data-id');

            if (confirm("Are you sure you want to delete this task?")) {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "update_task.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        taskItem.remove(); // Hapus item dari daftar
                    }
                };
                xhr.send("action=delete&id=" + taskId);
            }
        }
    </script>
</body>
</html>

