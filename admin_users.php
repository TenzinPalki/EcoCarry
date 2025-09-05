<?php
session_start();

// Check admin session
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}

// Fetch users
$sql = "SELECT id, username, email, role FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin - Manage Users | Eco Carry</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    nav {
      background: #2d4b36;
      padding: 25px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .nav-left {
      font-weight: bold;
      font-size: 1.4rem;
    }

    .nav-right a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      padding: 6px 14px;
      background: #66bb6a;
      border-radius: 4px;
      font-weight: normal;
      transition: background-color 0.3s;
      font-size: 1rem;
    }

    .nav-right a:hover {
      background: #4a9b4c;
    }

    .nav-right .logout {
      background: #c62828;
    }

    .nav-right .logout:hover {
      background: #9b2020;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      background: white;
      padding: 25px 30px;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
      margin-top: 0;
      margin-bottom: 25px;
      color: #2d4b36;
      font-weight: normal;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 10px;
      border-bottom: 1px solid #ddd;
      text-align: left;
      font-size: 0.95rem;
    }

    th {
      background: #f0f0f0;
      color: #2d4b36;
    }

    tr:hover {
      background: #f6f9f7;
    }

    button.action-btn {
      background: #66bb6a;
      color: white;
      border: none;
      padding: 6px 14px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 0.9rem;
      margin-right: 8px;
      transition: background-color 0.3s;
    }

    button.action-btn:hover {
      background: #4a9b4c;
    }

    button.delete-btn {
      background: #c62828;
    }

    button.delete-btn:hover {
      background: #9b2020;
    }

    /* Responsive */
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }
      .nav-right a {
        margin: 8px 8px 0 0;
      }
      table, thead, tbody, th, td, tr {
        display: block;
      }
      th, td {
        text-align: right;
        padding-left: 50%;
        position: relative;
      }
      th::before, td::before {
        position: absolute;
        left: 10px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
        text-align: left;
      }
      th:nth-of-type(1)::before { content: "ID"; }
      th:nth-of-type(2)::before { content: "Username"; }
      th:nth-of-type(3)::before { content: "Email"; }
      th:nth-of-type(4)::before { content: "Role"; }
      th:nth-of-type(5)::before { content: "Actions"; }
      td:nth-of-type(1)::before { content: "ID"; }
      td:nth-of-type(2)::before { content: "Username"; }
      td:nth-of-type(3)::before { content: "Email"; }
      td:nth-of-type(4)::before { content: "Role"; }
      td:nth-of-type(5)::before { content: "Actions"; }
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-left">Eco Carry Admin</div>
  <div class="nav-right">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="user_dashboard.php">Home</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Manage Users</h2>

  <?php if ($result && $result->num_rows > 0): ?>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($user = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($user['id']); ?></td>
          <td><?php echo htmlspecialchars($user['username']); ?></td>
          <td><?php echo htmlspecialchars($user['email']); ?></td>
          <td><?php echo htmlspecialchars(ucfirst($user['role'])); ?></td>
          <td>
            <form action="admin_edit_user.php" method="post" style="display:inline;">
              <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
              <button type="submit" class="action-btn">Edit</button>
            </form>
            <form action="admin_delete_user.php" method="post" style="display:inline;" onsubmit="return confirm('Delete this user?');">
              <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
              <button type="submit" class="action-btn delete-btn">Delete</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p>No users found.</p>
  <?php endif; ?>
</div>

</body>
</html>

<?php
$conn->close();
?>
