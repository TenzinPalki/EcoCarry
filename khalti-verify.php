<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user']['id'])) {
    echo "<script>alert('You are not logged in.'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user']['id'];

// Khalti redirect data
$order_id = $_GET['purchase_order_id'] ?? null;
$pidx     = $_GET['pidx'] ?? null;

if (!$order_id || !$pidx) {
    die("Invalid response from Khalti.");
}

// Verify payment with Khalti
$ch = curl_init("https://dev.khalti.com/api/v2/epayment/lookup/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Key " . KHALTI_SECRET_KEY,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["pidx" => $pidx]));
$response = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http !== 200) {
    echo "<pre>Lookup failed (HTTP $http)\n" . htmlspecialchars($response) . "</pre>";
    exit;
}

$data = json_decode($response, true);
$status = $data['status'] ?? 'Failed';
$transaction_id = $data['idx'] ?? null; // Khalti transaction ID

if ($status === 'Completed') {

    // Update orders table
    $stmt = $conn->prepare("
        UPDATE orders 
        SET status='Paid', payment_method='Khalti', transaction_id=?
        WHERE order_id=? AND user_id=?
    ");
    $stmt->bind_param("sii", $transaction_id, $order_id, $user_id);
    $stmt->execute();
    $stmt->close();

    // Clear user's cart
    $stmt2 = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $stmt2->close();

    // Redirect to order confirmation page
    header("Location: order_confirmation.php?order_id=" . urlencode($order_id));
    exit();

} else {
    // Redirect back to checkout with status
    header("Location: checkout.php?status=" . urlencode($status));
    exit();
}
?>