<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to To-Do List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f73c84ff, #f73c84ff);
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .welcome-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .welcome-container h1 {
            color: #b8185bff;
            font-size: 2.5rem;
        }

        .btn {
            background-color: #b8185bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.3s;
        }

        .btn:hover {
            background-color: #5a54d1;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1>Welcome to To-Do List</h1>
        <p>Your personal task manager to keep you organized and productive.</p>
        <button class="btn" id="start-button">Start</button>
    </div>

    <script>
        document.getElementById('start-button').addEventListener('click', function() {
            window.location.href = 'index.blade.php'; // Redirect to the to-do list page
        });
    </script>
</body>
</html>