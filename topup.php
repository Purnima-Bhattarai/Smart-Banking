<?php
include 'config.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['topup'])){

    $number = $_POST['number'];
    $amount = floatval($_POST['amount']);

    $user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

    if($amount <= 0){
        echo "<script>alert('Invalid Amount');</script>";
    }
    else if($user['balance'] < $amount){
        echo "<script>alert('Insufficient Balance');</script>";
    }
    else{
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id='$user_id'");

        $conn->query("INSERT INTO transactions(user_id,type,amount,details)
                      VALUES('$user_id','Mobile Topup',$amount,'Topup to $number')");

        echo "<script>alert('Topup Successful');
              window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Mobile Topup</title></head>
<body style="background:#141432;color:white;text-align:center;padding-top:100px;">

<h2>Mobile Top-up</h2>

<form method="POST">
    <input type="text" name="number" placeholder="Mobile Number" required><br><br>
    <input type="number" name="amount" placeholder="Amount" required><br><br>
    <button type="submit" name="topup">Top-up</button>
</form>

<br>
<a href="dashboard.php" style="color:#00ffcc;">Back</a>

</body>
</html>