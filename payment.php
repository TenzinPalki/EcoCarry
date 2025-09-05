<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If coming from checkout.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['checkout_data'] = $_POST; // store checkout form data
}

// Calculate cart total
$user_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT c.product_id, c.quantity, p.product_name, p.price 
                        FROM cart c
                        JOIN products p ON c.product_id=p.product_id
                        WHERE c.user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Fake Khalti numbers (you can also keep them in DB table 'fake_wallets')
$valid_wallets = [
    "9800000001" => "1111",
    "9800000002" => "2222",
    "9800000003" => "3333"
];

// Handle payment submit
$message = "";
if (isset($_POST['wallet_number']) && isset($_POST['pin'])) {
    $wallet = $_POST['wallet_number'];
    $pin = $_POST['pin'];

    if (isset($valid_wallets[$wallet]) && $valid_wallets[$wallet] === $pin) {
        // ✅ Payment success (fake)

        $checkout = $_SESSION['checkout_data'];

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, fullname, phone, email, address, total_amount, payment_status, payment_type, created_at) 
                                VALUES (?,?,?,?,?,?, 'Completed','FakeKhalti',NOW())");
        $stmt->bind_param("issssd", $user_id, $checkout['fullname'], $checkout['phone'], $checkout['email'], $checkout['address'], $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Insert order items
        foreach ($cart_items as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal) 
                                    VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("iisidd", $order_id, $item['product_id'], $item['product_name'], $item['quantity'], $item['price'], $subtotal);
            $stmt->execute();
            $stmt->close();
        }

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id=$user_id");

        header("Location: success.php?order_id=" . $order_id);
        exit();
    } else {
        $message = "❌ Invalid wallet number or PIN!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fake Khalti Payment | Eco Carry</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f9fafb;margin:0;padding:0;}
.container{max-width:400px;margin:60px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
h2{text-align:center;color:#5c2d91;margin-bottom:20px;}
.form-group{margin-bottom:18px;}
label{font-weight:600;display:block;margin-bottom:6px;}
input{width:100%;padding:12px;border:1px solid #ccc;border-radius:6px;font-size:1rem;}
.btn{display:block;width:100%;padding:14px;background:#5c2d91;color:#fff;font-size:1.1rem;border:none;border-radius:8px;cursor:pointer;}
.btn:hover{background:#4a2173;}
.message{text-align:center;color:red;margin-bottom:10px;font-weight:bold;}
.total{margin:20px 0;font-size:1.2rem;text-align:center;color:#333;}
</style>
</head>
<body>

<div class="container">
    <h2>Khalti Payment (Fake)</h2>

    <?php if($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="total">Payable Amount: <b>Rs. <?php echo number_format($total,2); ?></b></div>

    <form method="post">
        <div class="form-group">
            <label>Wallet Number</label>
            <input type="text" name="wallet_number" required placeholder="98XXXXXXXX">
        </div>
        <div class="form-group">
            <label>MPIN</label>
            <input type="password" name="pin" required placeholder="****">
        </div>
        <button type="submit" class="btn">Pay Now</button>
    </form>
</div>

</body>
</html>
