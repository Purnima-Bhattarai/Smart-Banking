<?php
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['send'])){

    $receiver_email = $_POST['email'];
    $amount = floatval($_POST['amount']);

    // Get sender info
    $sender = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

    // Check receiver exists
    $receiver_check = $conn->query("SELECT * FROM users WHERE email='$receiver_email'");

    if($receiver_check->num_rows == 0){
        echo "<script>alert('Receiver not found');</script>";
    }
    else if($amount <= 0){
        echo "<script>alert('Invalid Amount');</script>";
    }
    else if($sender['balance'] < $amount){
        echo "<script>alert('Insufficient Balance');</script>";
    }
    else{
        $receiver = $receiver_check->fetch_assoc();

        // Deduct sender
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id='$user_id'");

        // Add receiver
        $conn->query("UPDATE users SET balance = balance + $amount WHERE email='$receiver_email'");

        // Insert transaction
        $conn->query("INSERT INTO transactions(user_id,type,amount,details)
                      VALUES('$user_id','Transfer',$amount,'Sent to $receiver_email')");

        echo "<script>alert('Transfer Successful');
              window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Send Money</title></head>
<body style="background:#141432;color:white;text-align:center;padding-top:100px;">

<h2>Send Money</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Receiver Email" required><br><br>
    <input type="number" name="amount" placeholder="Amount" required><br><br>
    <button type="submit" name="send">Send</button>
</form>

<br>
<a href="dashboard.php" style="color:#00ffcc;">Back to Dashboard</a>

</body>
</html>