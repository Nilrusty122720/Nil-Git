<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f4f6f9;
        }

        .register-container{
            background:white;
            width:350px;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        .register-container h2{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        .input-group{
            margin-bottom:15px;
        }

        .input-group label{
            display:block;
            margin-bottom:5px;
            color:#555;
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
            background:#007bff;
            color:white;
            font-size:16px;
            border-radius:6px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:#0056b3;
        }

        .message{
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
            text-align:center;
        }

        .error{
            background:#ffe5e5;
            color:#d8000c;
        }

        .login-link{
            text-align:center;
            margin-top:15px;
        }

        .login-link a{
            text-decoration:none;
            color:#007bff;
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
include 'db.php';

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $plainPassword = trim($_POST['password']);

    if (!empty($username) && !empty($plainPassword)) {

        $password = password_hash($plainPassword, PASSWORD_DEFAULT);

        try {

            $stmt = $db->prepare("
                INSERT INTO users (username, password)
                VALUES (?, ?)
            ");

            $stmt->execute([$username, $password]);

            header("Location: login.php");
            exit();

        } catch (PDOException $e) {

            $message = "Username already exists!";
            $messageType = "error";
        }

    } else {

        $message = "Please fill in all fields.";
        $messageType = "error";
    }
}
?>

<div class="register-container">

    <h2>Create Account</h2>

    <?php if($message): ?>
        <div class="message <?= $messageType ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>

            <input 
                type="text" 
                name="username" 
                placeholder="Enter username"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>

            <input 
                type="password" 
                name="password" 
                placeholder="Enter password"
                required
            >
        </div>

        <button type="submit" class="btn">
            Register
        </button>

    </form>

    <div class="login-link">
        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>

</div>

</body>
</html>