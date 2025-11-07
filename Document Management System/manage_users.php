<?php
session_start();
include('includesdb.php');

// Only allow admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$_POST['role'], $_POST['user_id']]);
    header("Location: manage_users.php");
    exit;
}

// Handle deletion
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    if ($deleteId != $_SESSION['user_id']) { // prevent self-deletion
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$deleteId]);
    }
    header("Location: manage_users.php");
    exit;
}

// Fetch all users
$stmt = $pdo->query("SELECT id, username, role FROM users ORDER BY id ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Users</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 3rem auto;
      padding: 2rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 2rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
    }

    table th, table td {
      padding: 1rem;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    table th {
      background-color: #667eea;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    select, button {
      padding: 0.4rem 0.6rem;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 0.95rem;
    }

    .btn-delete {
      background: #d93025;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    .btn-delete:hover {
      background: #b3251d;
    }

    .btn-back {
      text-decoration: none;
      display: inline-block;
      background: #667eea;
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.2s ease;
    }

    .btn-back:hover {
      background: #5563c1;
    }

    @media (max-width: 600px) {
      table, table th, table td {
        font-size: 0.85rem;
      }

      select, button {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Manage Users</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Change Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td><?= $user['id'] ?></td>
          <td><?= htmlspecialchars($user['username']) ?></td>
          <td><?= $user['role'] ?></td>
          <td>
            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                <select name="role">
                  <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                  <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <button type="submit">Update</button>
              </form>
            <?php else: ?>
              (You)
            <?php endif; ?>
          </td>
          <td>
            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
              <a class="btn-delete" href="manage_users.php?delete=<?= $user['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

</body>
</html>
