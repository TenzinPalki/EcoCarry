<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = intval($_POST['user_id'] ?? 0);

  if ($user_id > 0) {
    $conn = new mysqli("localhost", "root", "", "ecobags");
    if ($conn->connect_error) {
      die("DB Connection failed: " . $conn->connect_error);
    }

    // Prevent deleting self
    if ($user_id == $_SESSION['user_id']) {
      header("Location: admin_users.php?error=Cannot delete your own account");
      exit();
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
      $stmt->close();
      $conn->close();
      header("Location: admin_users.php?msg=User deleted successfully");
      exit();
    } else {
      $stmt->close();
      $conn->close();
      header("Location: admin_users.php?error=Error deleting user");
      exit();
    }
  }
}

header("Location: admin_users.php");
exit();
?>
