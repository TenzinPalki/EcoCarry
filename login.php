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

// Login logic
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email']);
  $pass = trim($_POST['password']);
  $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

  if (empty($email) || empty($pass)) {
    $error = "Please fill in all fields.";
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
      $user = $result->fetch_assoc();

      // ✅ Use password_verify if hashed passwords are used
      if (password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $user['role'];

        // ✅ Redirect to the original page or dashboard
        if (!empty($redirect)) {
          header("Location: " . $redirect);
        } else {
          if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
          } else {
            header("Location: user_dashboard.php");
          }
        }
        exit();
      } else {
        $error = "Incorrect password.";
      }
    } else {
      $error = "No account found with that email.";
    }
    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eco Carry | Login</title>
  <style>
    body {
      background-color: #f4f7f3;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #2d4b36;
    }

    input[type="email"], input[type="password"] {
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
    }

    .register-section {
      margin-top: 20px;
      font-size: 0.95rem;
      color: #2d4b36;
    }

    .register-section a {
      color: #66bb6a;
      text-decoration: none;
      font-weight: bold;
      margin-left: 6px;
    }

    .register-section a:hover {
      text-decoration: underline;
    }

    .back-home-link {
      margin-top: 15px;
      font-size: 0.95rem;
    }

    .back-home-link a {
      text-decoration: none;
      color: #2d4b36;
      font-weight: bold;
    }

    .back-home-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Login to Eco Carry</h2>

  <form method="POST" action="">
    <input type="email" name="email" placeholder="Enter your email" required />
    <input type="password" name="password" placeholder="Enter your password" required />
    <button type="submit">Login</button>

    <?php if ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
  </form>

  <div class="register-section">
    If you are not yet a member,
    <a href="register.php">Register here</a>
  </div>

  <div class="back-home-link">
    <a href="home.php">← Go back to Home</a>
  </div>
</div>

</body>
</html>
