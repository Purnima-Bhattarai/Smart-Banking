<?php
include 'config.php';

if(isset($_POST['register'])){

    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        echo "<script>alert('Email already exists');</script>";
    } else {

        $sql = "INSERT INTO users(fullname,email,password,balance)
                VALUES('$name','$email','$password',5000)";

        if($conn->query($sql)){
            echo "<script>alert('Registration Successful');
                  window.location='login.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body style="background:#141432;color:white;text-align:center;padding-top:100px;">

<h2>Create Account</h2>

<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php" style="color:#00ffcc;">Already have account? Login</a>

</body>
</html>