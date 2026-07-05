

<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SmartBank</title>
    <style>
        body{
            background:#0f0f1b;
            color:white;
            text-align:center;
            font-family:Arial;
            padding-top:100px;
        }
        button{
            padding:12px 20px;
            margin:10px;
            border:none;
            background:#00ffcc;
            font-weight:bold;
            border-radius:8px;
            cursor:pointer;
        }
        button:hover{
            background:#00ccaa;
        }
    </style>
</head>
<body>

<h1>SMARTBANK</h1>
<p>Secure Digital Banking Platform</p>

<a href="register.php">
    <button>Create Account</button>
</a>

<a href="login.php">
    <button>Login</button>
</a>

</body>
</html>