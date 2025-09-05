<?php
session_start();

// Only admin access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle admin reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'], $_POST['reply_user_id'])) {
    $replyMessage = trim($_POST['reply_message']);
    $replyUserId = intval($_POST['reply_user_id']);

    if ($replyMessage !== '') {
        $stmt = $conn->prepare("INSERT INTO support_messages (id, user_id, message, sender, created_at) VALUES (?, ?, 'admin', NOW())");
        $stmt->bind_param("is", $replyUserId, $replyMessage);
        $stmt->execute();
        $stmt->close();
        
        // Redirect to avoid form resubmission
        header("Location: adminsupport.php");
        exit();
    }
}

// Fetch all support messages grouped by user
$sql = "SELECT sm.*, u.full_name, u.email 
        FROM support_messages sm 
        JOIN users u ON sm.user_id = u.id 
        ORDER BY sm.user_id, sm.created_at ASC";

$result = $conn->query($sql);

$messagesByUser = [];
while ($row = $result->fetch_assoc()) {
    $messagesByUser[$row['user_id']]['user_info'] = [
        'name' => $row['full_name'],
        'email' => $row['email']
    ];
    $messagesByUser[$row['user_id']]['messages'][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Support | Eco Carry</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f3;
      margin: 0;
      padding: 0 10px 40px 10px;
    }
    nav {
      background-color: #2d4b36;
      color: white;
      padding: 18px 40px;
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
      max-width: 1000px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2d4b36;
      margin-bottom: 30px;
    }
    .user-block {
      border-bottom: 1px solid #ccc;
      padding-bottom: 30px;
      margin-bottom: 30px;
    }
    .user-header {
      font-weight: bold;
      font-size: 1.1rem;
      margin-bottom: 10px;
      color: #333;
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
    }
    .user {
      background-color: #e0f7e9;
      align-self: flex-start;
    }
    .admin {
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
    form.reply-form {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }
    form.reply-form textarea {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      resize: none;
    }
    form.reply-form button {
      background-color: #2d4b36;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-size: 1rem;
      cursor: pointer;
    }
    .no-messages {
      text-align: center;
      font-size: 1.1rem;
      color: #888;
    }
  </style>
</head>
<body>

<nav>
  <div class="logo">Eco Carry</div>
  <div class="nav-links">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="home.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Customer Support Messages & Replies</h2>

  <?php if (!empty($messagesByUser)): ?>
    <?php foreach ($messagesByUser as $userId => $userData): ?>
      <div class="user-block">
        <div class="user-header">
          <?= htmlspecialchars($userData['user_info']['name']) ?> (<?= htmlspecialchars($userData['user_info']['email']) ?>)
        </div>
        <div class="chat">
          <?php foreach ($userData['messages'] as $msg): ?>
            <div class="message <?= $msg['sender'] === 'admin' ? 'admin' : 'user' ?>">
              <?= nl2br(htmlspecialchars($msg['message'])) ?>
              <small><?= $msg['sender'] === 'admin' ? 'Admin' : 'User' ?> • <?= date("M d, Y H:i", strtotime($msg['created_at'])) ?></small>
            </div>
          <?php endforeach; ?>
        </div>
        <form method="POST" class="reply-form">
          <textarea name="reply_message" rows="2" placeholder="Write a reply..." required></textarea>
          <input type="hidden" name="reply_user_id" value="<?= $userId ?>">
          <button type="submit">Send Reply</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-messages">No support messages found.</div>
  <?php endif; ?>
</div>

</body>
</html>


