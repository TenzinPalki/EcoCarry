<?php
session_start();

// ✅ Only logged-in users can access
if (!isset($_SESSION['user'])) {
    header("Location: login.php?redirect=contact.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['user']['id'];

// ✅ Handle message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['message']))) {
    $message = $conn->real_escape_string(trim($_POST['message']));

    $stmt = $conn->prepare("INSERT INTO support_messages (user_id, message, sender, created_at) VALUES (?, ?, 'user', NOW())");
    $stmt->bind_param("is", $userId, $message);
    $stmt->execute();
    $stmt->close();

    header("Location: contact.php");
    exit();
}

// ✅ Fetch all messages related to the user
$messages = $conn->query("SELECT * FROM support_messages WHERE user_id = $userId ORDER BY created_at ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Admin | Eco Carry</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f3;
      margin: 0;
      padding: 0;
    }

    nav {
      background-color: #2d4b36;
      padding: 18px 40px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav .logo {
      font-size: 1.8rem;
      font-weight: bold;
    }

    nav .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      background: #4caf50;
      padding: 8px 14px;
      border-radius: 6px;
      margin-left: 10px;
    }

    .container {
      max-width: 750px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2d4b36;
      margin-bottom: 20px;
    }

    .chat {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 20px;
    }

    .message {
      padding: 12px 16px;
      border-radius: 10px;
      max-width: 70%;
      font-size: 1rem;
      line-height: 1.4;
      word-wrap: break-word;
      position: relative;
    }

    .message.user {
      background-color: #e0f7e9;
      align-self: flex-start;
    }

    .message.admin {
      background-color: #66bb6a;
      color: white;
      align-self: flex-end;
    }

    .message small {
      display: block;
      margin-top: 5px;
      font-size: 0.75rem;
      color: #555;
    }

    form {
      display: flex;
      gap: 10px;
    }

    textarea {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      resize: none;
    }

    button {
      background-color: #2d4b36;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-size: 1rem;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav>
  <div class="logo">Eco Carry</div>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<!-- Support Container -->
<div class="container">
  <h2>Contact Admin Support</h2>

  <div class="chat">
    <?php while ($row = $messages->fetch_assoc()): ?>
      <div class="message <?= $row['sender'] === 'admin' ? 'admin' : 'user' ?>">
        <?= nl2br(htmlspecialchars($row['message'])) ?>
        <small><?= $row['sender'] === 'admin' ? 'Admin' : 'You' ?> • <?= date('M d, Y H:i', strtotime($row['created_at'])) ?></small>
      </div>
    <?php endwhile; ?>
  </div>

  <form method="POST">
    <textarea name="message" rows="3" placeholder="Type your message here..." required></textarea>
    <button type="submit">Send</button>
  </form>
</div>

</body>
</html>
