<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
$userEmail = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET fullname=?, phone=?, password=? WHERE email=?");
        $update->bind_param("ssss", $fullname, $phone, $hashedPassword, $userEmail);
    } else {
        $update = $conn->prepare("UPDATE users SET fullname=?, phone=? WHERE email=?");
        $update->bind_param("sss", $fullname, $phone, $userEmail);
    }
    $update->execute();
    $success = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM users WHERE email = '$userEmail'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7f3;
      padding: 40px;
    }
    .profile-box {
      max-width: 500px;
      margin: auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2d4b36;
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      background-color: #66bb6a;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    .success {
      color: green;
      text-align: center;
      margin-bottom: 15px;
    }
    .toggle-password {
      position: absolute;
      right: 30px;
      top: 25px;
      cursor: pointer;
      font-size: 14px;
      color: #2d4b36;
    }
    .password-wrapper {
      position: relative;
    }
  </style>
</head>
<body>
  <div class="profile-box">
  <h2><i class="fas fa-user-circle"></i> My Profile</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

      <label>Email (readonly)</label>
      <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>

      <label>Phone</label>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

      <label>New Password (leave blank to keep current)</label>
      <div class="password-wrapper">
        <input type="password" id="password" name="password" placeholder="Enter new password">
        <span class="toggle-password" onclick="togglePassword()">Show</span>
      </div>

      <button type="submit">Update Profile</button>
    </form>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      const toggleBtn = document.querySelector(".toggle-password");
      if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleBtn.textContent = "Hide";
      } else {
        passwordField.type = "password";
        toggleBtn.textContent = "Show";
      }
    }
  </script>
</body>
</html>
