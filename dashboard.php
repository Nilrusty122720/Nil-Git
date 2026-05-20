<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo Dashboard</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f6f9;
            min-height:100vh;
            display:flex;
            justify-content:center;
            padding:40px;
        }

        .container{
            width:100%;
            max-width:700px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        .top-bar h2{
            color:#333;
        }

        .logout-btn{
            text-decoration:none;
            background:#dc3545;
            color:white;
            padding:10px 15px;
            border-radius:5px;
            transition:0.3s;
        }

        .logout-btn:hover{
            background:#b52a37;
        }

        .task-form{
            display:flex;
            gap:10px;
            margin-bottom:25px;
        }

        .task-form input{
            flex:1;
            padding:12px;
            border:1px solid #ccc;
            border-radius:6px;
            outline:none;
        }

        .task-form input:focus{
            border-color:#007bff;
        }

        .task-form button{
            padding:12px 20px;
            border:none;
            background:#007bff;
            color:white;
            border-radius:6px;
            cursor:pointer;
            transition:0.3s;
        }

        .task-form button:hover{
            background:#0056b3;
        }

        .task-list{
            list-style:none;
        }

        .task-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            background:#f8f9fa;
            padding:15px;
            margin-bottom:12px;
            border-radius:8px;
            transition:0.3s;
        }

        .task-item:hover{
            background:#eef2f7;
        }

        .task-text{
            color:#333;
            font-size:16px;
        }

        .actions a{
            text-decoration:none;
            margin-left:10px;
            font-size:18px;
        }

        .edit{
            color:#007bff;
        }

        .delete{
            color:#dc3545;
        }

        .empty{
            text-align:center;
            color:#888;
            margin-top:20px;
        }
    </style>

    <script>
        history.pushState(null, null, location.href);

        window.onpopstate = function () {
            history.go(1);
        };
    </script>
</head>
<body>

<?php
include 'auth.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ?");
$stmt->execute([$user_id]);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">

    <div class="top-bar">
        <h2>📝 Todo Dashboard</h2>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>
    </div>

    <form action="add_task.php" method="POST" class="task-form">

        <input 
            type="text" 
            name="task" 
            placeholder="Enter new task..." 
            required
        >

        <button type="submit">
            Add Task
        </button>

    </form>

    <ul class="task-list">

        <?php if(count($tasks) > 0): ?>

            <?php foreach ($tasks as $task): ?>

                <li class="task-item">

                    <span class="task-text">
                        <?= htmlspecialchars($task['task']) ?>
                    </span>

                    <div class="actions">

                        <a 
                            href="edit_task.php?id=<?= $task['id'] ?>" 
                            class="edit"
                            title="Edit"
                        >
                            ✏️
                        </a>

                        <a 
                            href="delete_task.php?id=<?= $task['id'] ?>" 
                            class="delete"
                            title="Delete"
                            onclick="return confirm('Delete this task?')"
                        >
                            ❌
                        </a>

                    </div>

                </li>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty">
                No tasks yet. Add your first task!
            </p>

        <?php endif; ?>

    </ul>

</div>

</body>
</html>