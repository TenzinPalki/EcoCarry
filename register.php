<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "ecobags";
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Clean input
  $fullname = trim($_POST['fullname']);
  $username = trim($_POST['username']);
  $phone = trim($_POST['phone']);
  $email = trim($_POST['email']);
  $pass = trim($_POST['password']);

  // Basic validation
  if (empty($fullname) || empty($username) || empty($phone) || empty($email) || empty($pass)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format.";
  } elseif (!preg_match('/^[0-9]{7,15}$/', $phone)) {
    $error = "Phone number must be 7 to 15 digits.";
  } else {
    // Check if email or username already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $error = "Email or username already taken.";
    } else {
      $stmt->close();
      // Hash password
      $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

      $stmt = $conn->prepare("INSERT INTO users (fullname, username, phone, email, password) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("sssss", $fullname, $username, $phone, $email, $hashed_pass);

      if ($stmt->execute()) {
        $success = "Registration successful! You can now <a href='login.php'>login</a>.";
      } else {
        $error = "Error during registration. Please try again.";
      }
    }
    $stmt->close();
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eco Carry | Register</title>
  <style>
    body {
      background-color: #f4f7f3;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 20px;
    }
    .register-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2d4b36;
    }
    input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #66bb6a;
      border: none;
      border-radius: 6px;
      color: white;
      font-weight: bold;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 10px;
    }
    .error {
      color: red;
      margin-top: 10px;
      text-align: center;
    }
    .success {
      color: green;
      margin-top: 10px;
      text-align: center;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      text-decoration: none;
      color: #2d4b36;
      font-size: 0.95rem;
    }

    .login-link {
  text-align: center;
  margin-top: 15px;
  font-size: 0.95rem;
  color: #2d4b36;
}

.login-link a {
  color: #66bb6a;
  font-weight: bold;
  text-decoration: none;
  margin-left: 5px;
}

.login-link a:hover {
  text-decoration: underline;
}

  </style>
</head>
<body>

<div class="register-container">
  <h2>Create an Account</h2>
  <form method="POST" action="">
    <input type="text" name="fullname" placeholder="Full Name" required value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>" />
    <input type="text" name="username" placeholder="Username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" />
    <input type="tel" name="phone" placeholder="Phone Number" required pattern="[0-9]{7,15}" title="7 to 15 digits" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>" />
    <input type="email" name="email" placeholder="Email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Register</button>
    <?php if ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php elseif ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
  </form>
 
  <div class="login-link">
  Already have an account?
  <a href="login.php">Login here</a>
</div>

</div>

</body>
</html>
