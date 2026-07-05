<?php
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
$transactions = $conn->query("SELECT * FROM transactions WHERE user_id='$user_id' ORDER BY date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartBank Dashboard</title>
<style>

body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f0f1b,#1b1b2f);
    color:white;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
    background:#141432;
}

.logo{
    font-size:22px;
    font-weight:bold;
    color:#00ffcc;
}

.profile{
    font-size:14px;
}

.container{
    width:90%;
    max-width:900px;
    margin:30px auto;
}

/* Wallet Card */
.wallet{
    background: linear-gradient(135deg,#00ffcc,#007766);
    padding:30px;
    border-radius:20px;
    color:black;
    margin-bottom:30px;
}

.wallet h2{
    margin:0;
}

/* Feature Grid */
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(150px,1fr));
    gap:20px;
}

.card{
    background:#1f1f3a;
    padding:20px;
    border-radius:15px;
    text-align:center;
    cursor:pointer;
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
    background:#24244a;
}

/* Transaction list */
.transaction{
    background:#1c1c35;
    padding:10px;
    border-radius:10px;
    margin-bottom:10px;
    font-size:14px;
}

a{
    text-decoration:none;
    color:white;
}

.logout{
    background:red;
    padding:6px 12px;
    border-radius:6px;
    font-size:12px;
}

</style>
</head>

<body>

<div class="navbar">
    <div class="logo">SMARTBANK</div>
    <div class="profile">
        <?php echo $user['fullname']; ?> |
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Wallet Balance Card -->
    <div class="wallet">
        <h4>Available Balance</h4>
        <h2>Rs. <?php echo $user['balance']; ?></h2>
    </div>

    <!-- eSewa-like Quick Features -->
    <div class="grid">
        <a href="transfer.php">
            <div class="card">💸<br>Send Money</div>
        </a>

        <a href="topup.php">
            <div class="card">📱<br>Mobile Top-Up</div>
        </a>

        <a href="payment.php">
            <div class="card">💡<br>Pay Bills</div>
        </a>

        <a href="#">
            <div class="card">📊<br>Transaction History</div>
        </a>
    </div>

    <br><br>

    <h3>Recent Transactions</h3>

    <?php while($row = $transactions->fetch_assoc()){ ?>
        <div class="transaction">
            <?php echo $row['type']; ?> - Rs. <?php echo $row['amount']; ?>
            <br>
            <small><?php echo $row['date']; ?></small>
        </div>
    <?php } ?>

</div>

</body>
</html>
