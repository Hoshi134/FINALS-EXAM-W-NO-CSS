<?php
include 'db_connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$menu = [
    'Fishball' => 30,
    'Kikiam' => 40,
    'Corndog' => 50
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_item = $_POST['order_item'];
    $quantity = (int)$_POST['quantity'];
    $cash = (float)$_POST['cash'];

    if (array_key_exists($order_item, $menu) && $quantity > 0 && $cash > 0) {
        $price = $menu[$order_item];
        $total_cost = $price * $quantity;
        
        if ($cash >= $total_cost) {
            $_SESSION['order_item'] = $order_item;
            $_SESSION['quantity'] = $quantity;
            $_SESSION['cash'] = $cash;
            $_SESSION['total_cost'] = $total_cost;
            $_SESSION['change'] = $cash - $total_cost;

            header("Location: confirmation.php");
            exit();
        } else {
            $error_message = "Cash given is less than the total cost.";
        }
    } else {
        $error_message = "Invalid order details.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Canteen Order</title>
</head>
<body>
    <h1>Welcome to the canteen, <span style="color: red;"><?php echo htmlspecialchars($username); ?></span></h1>
    
    <h2>Here are the prices:</h2>
    <a href="logout.php">Logout</a>

    <ul>
        <?php foreach ($menu as $item => $price): ?>
            <li><?php echo $item; ?> - <?php echo $price; ?> PHP</li>
        <?php endforeach; ?>
    </ul>
    
    <?php if (!empty($error_message)): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <form action="canteen.php" method="POST">
        <label for="order_item">Choose your order:</label>
        <select name="order_item" id="order_item">
            <?php foreach ($menu as $item => $price): ?>
                <option value="<?php echo $item; ?>"><?php echo $item; ?></option>
            <?php endforeach; ?>
        </select>
        <br>
        
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" required min="1">
        <br>
        
        <label for="cash">Cash:</label>
        <input type="number" name="cash" required min="1" step="any">
        <br>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>