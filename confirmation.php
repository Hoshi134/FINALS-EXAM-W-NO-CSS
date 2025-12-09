<?php
include 'db_connect.php';

if (!isset($_SESSION['username'], $_SESSION['total_cost'], $_SESSION['change'])) {
    header("Location: canteen.php");
    exit();
}

$username = $_SESSION['username'];
$total_cost = $_SESSION['total_cost'];
$change = $_SESSION['change'];

// Clear the order-specific session variables after display
unset($_SESSION['order_item'], $_SESSION['quantity'], $_SESSION['cash']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h2>The total cost is **<?php echo number_format($total_cost); ?>**</h2>
    <h2>Your change is **<?php echo number_format($change); ?>**</h2>
    <h2>Thanks for the order! **<?php echo htmlspecialchars($username); ?>**</h2>
    <br>
    <p><a href="canteen.php">Place a new order</a> | <a href="logout.php">Logout</a></p>
</body>
</html>