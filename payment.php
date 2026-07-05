<?php
include 'config.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['pay'])){

    $bill_type = $_POST['bill_type'];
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
                      VALUES('$user_id','Bill Payment',$amount,'Paid $bill_type Bill')");

        echo "<script>alert('Bill Paid Successfully');
              window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Pay Bill</title></head>
<body style="background:#141432;color:white;text-align:center;padding-top:100px;">

<h2>Pay Bills</h2>

<form method="POST">
    <select name="bill_type">
        <option>Electricity</option>
        <option>Water</option>
        <option>Internet</option>
    </select><br><br>

    <input type="number" name="amount" placeholder="Amount" required><br><br>

    <button type="submit" name="pay">Pay</button>
</form>

<br>
<a href="dashboard.php" style="color:#00ffcc;">Back</a>

</body>
</html>