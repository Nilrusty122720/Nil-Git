<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f6f9;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .container{
            width:100%;
            max-width:400px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            color:#333;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            color:#555;
            font-weight:bold;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:6px;
            outline:none;
            transition:0.3s;
        }

        .input-group input:focus{
            border-color:#007bff;
        }

        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .update-btn{
            background:#007bff;
            color:white;
            margin-bottom:12px;
        }

        .update-btn:hover{
            background:#0056b3;
        }

        .back-btn{
            display:block;
            text-align:center;
            padding:12px;
            border-radius:6px;
            background:#6c757d;
            color:white;
            text-decoration:none;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#545b62;
        }

        .error{
            background:#ffe5e5;
            color:#d8000c;
            padding:10px;
            border-radius:5px;
            margin-bottom:15px;
            text-align:center;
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

$error = "";

$id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$id) {
    die("Invalid task ID.");
}

/*
|--------------------------------------------------------------------------
| Get Task
|--------------------------------------------------------------------------
*/

$stmt = $db->prepare("
    SELECT * FROM tasks 
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$id, $user_id]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Task not found or access denied.");
}

/*
|--------------------------------------------------------------------------
| Update Task
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $new_task = trim($_POST['task']);

    if (!empty($new_task)) {

        $stmt = $db->prepare("
            UPDATE tasks 
            SET task = ? 
            WHERE id = ? AND user_id = ?
        ");

        $stmt->execute([$new_task, $id, $user_id]);

        header("Location: dashboard.php");
        exit();

    } else {

        $error = "Task cannot be empty.";
    }
}
?>

<div class="container">

    <h2>✏️ Edit Task</h2>

    <?php if($error): ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">

            <label>Task Name</label>

            <input 
                type="text" 
                name="task"
                value="<?= htmlspecialchars($task['task']) ?>"
                required
            >

        </div>

        <button type="submit" class="btn update-btn">
            Update Task
        </button>

    </form>

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>