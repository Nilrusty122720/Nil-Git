<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Todo App</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f5f7fb;
        }

        .card{
            width:100%;
            max-width:380px;
            background:#fff;
            padding:40px;
            border-radius:16px;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
        }

        .logo{
            text-align:center;
            margin-bottom:10px;
            font-size:40px;
        }

        h2{
            text-align:center;
            margin-bottom:8px;
            color:#222;
        }

        .subtitle{
            text-align:center;
            color:#777;
            margin-bottom:30px;
            font-size:14px;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-group label{
            display:block;
            margin-bottom:6px;
            color:#444;
            font-size:14px;
            font-weight:600;
        }

        .input-group input{
            width:100%;
            padding:14px;
            border:1px solid #ddd;
            border-radius:10px;
            outline:none;
            transition:0.3s;
            font-size:15px;
        }

        .input-group input:focus{
            border-color:#4f46e5;
            box-shadow:0 0 0 4px rgba(79,70,229,0.1);
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            background:#4f46e5;
            color:white;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:#4338ca;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            font-size:14px;
            color:#666;
        }

        .footer a{
            color:#4f46e5;
            text-decoration:none;
            font-weight:600;
        }

        .error{
            background:#ffe5e5;
            color:#d8000c;
            padding:12px;
            border-radius:8px;
            margin-bottom:18px;
            text-align:center;
            font-size:14px;
        }

    </style>
</head>
<body>

<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'], $user['password'])) {

        $_SESSION['user_id'] = $user['id'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<div class="card">

    <div class="logo">📝</div>

    <h2>Welcome Back</h2>

    <p class="subtitle">
        Login to continue managing your tasks
    </p>

    <?php if($error): ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

    <div class="footer">
        Don’t have an account?
        <a href="register.php">Register</a>
    </div>

</div>

</body>
</html>