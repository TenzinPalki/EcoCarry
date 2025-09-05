<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = intval($_POST['user_id'] ?? 0);

  if (isset($_POST['update'])) {
    // Update user details
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $role = $conn->real_escape_string(trim($_POST['role']));

    if ($user_id > 0 && $username && $email && $role) {
      $sql = "UPDATE users SET username='$username', email='$email', role='$role' WHERE id=$user_id";
      if ($conn->query($sql)) {
        header("Location: admin_users.php?msg=User updated successfully");
        exit();
      } else {
        $error = "Error updating user: " . $conn->error;
      }
    } else {
      $error = "Please fill all fields.";
    }
  }
} else {
  $user_id = intval($_GET['id'] ?? 0);
}

if ($user_id > 0) {
  $stmt = $conn->prepare("SELECT username, email, role FROM users WHERE id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->bind_result($username, $email, $role);
  $stmt->fetch();
  $stmt->close();
} else {
  header("Location: admin_users.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit User | Eco Carry Admin</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0; padding: 0;
      color: #333;
    }
    nav {
      background: #2d4b36;
      padding: 12px 30px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: normal;
      font-size: 1rem;
      background: #66bb6a;
      padding: 6px 14px;
      border-radius: 4px;
    }
    nav a:hover {
      background: #4a9b4c;
    }
    .container {
      max-width: 480px;
      margin: 40px auto;
      background: white;
      padding: 20px 25px;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    h2 {
      color: #2d4b36;
      margin-top: 0;
      margin-bottom: 20px;
      font-weight: normal;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      margin-top: 15px;
    }
    input[type="text"], input[type="email"], select {
      width: 100%;
      padding: 8px 10px;
      margin-top: 4px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
      box-sizing: border-box;
    }
    button {
      margin-top: 25px;
      background: #2d4b36;
      color: white;
      border: none;
      padding: 10px 18px;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    button:hover {
      background: #1f3624;
    }
    .error {
      color: #c62828;
      margin-top: 12px;
    }
  </style>
</head>
<body>

<nav>
  <div>Eco Carry Admin</div>
  <a href="admin_users.php">Back to Users</a>
</nav>

<div class="container">
  <h2>Edit User</h2>

  <?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>" />
    
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required />

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required />

    <label for="role">Role:</label>
    <select id="role" name="role" required>
      <option value="user" <?php if($role==='user') echo 'selected'; ?>>User</option>
      <option value="admin" <?php if($role==='admin') echo 'selected'; ?>>Admin</option>
      <option value="manager" <?php if($role==='manager') echo 'selected'; ?>>Manager</option>
    </select>

    <button type="submit" name="update">Update User</button>
  </form>
</div>

</body>
</html>

<?php $conn->close(); ?>
