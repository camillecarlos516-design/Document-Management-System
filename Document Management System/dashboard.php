<?php
session_start();
include('includesdb.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role'];
$username = $_SESSION['username'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      background: #f4f6f8;
      color: #333;
    }

    .navbar {
      background: #4b6cb7;
      background: linear-gradient(to right, #182848, #4b6cb7);
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar h1 {
      margin: 0;
      font-size: 1.6rem;
      font-weight: bold;
    }

    .navbar .role {
      font-size: 1rem;
      font-weight: 500;
    }

    .dashboard-container {
      max-width: 1100px;
      margin: 2.5rem auto;
      padding: 2.5rem;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
    }

    .welcome {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 2rem;
      color: #222;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .card {
      background: #f0f1f5;
      padding: 1.75rem 1.25rem;
      border-radius: 12px;
      text-align: center;
      transition: all 0.3s ease-in-out;
      cursor: pointer;
      text-decoration: none;
      color: #333;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .card:hover {
      background: #667eea;
      color: white;
      transform: translateY(-5px);
    }

    .card-icon {
      font-size: 2.5rem;
      margin-bottom: 0.8rem;
      display: block;
    }

    .logout {
      display: inline-block;
      background: #d93025;
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .logout:hover {
      background: #b3251d;
    }

    @media (max-width: 600px) {
      .dashboard-container {
        padding: 1.5rem;
        margin: 1rem;
      }

      .welcome {
        font-size: 1.25rem;
      }
    }
  </style>
</head>
<body>

  <div class="navbar">
    <h1>📁 Document System</h1>
    <div class="role"><?= ucfirst($role) ?> Panel</div>
  </div>

  <div class="dashboard-container">
    <div class="welcome">Welcome, (<?= ucfirst($role) ?>)!</div>

    <div class="card-grid">
      <?php if ($role === 'admin'): ?>
        <a class="card" href="upload.php">
          <span class="card-icon">📤</span>
          Upload Document
        </a>
        <a class="card" href="manage.php">
          <span class="card-icon">🛠️</span>
          Manage Documents
        </a>
        <a class="card" href="manage_users.php">
          <span class="card-icon">👥</span>
          Manage Users
        </a>
      <?php endif; ?>

      <a class="card" href="search.php">
        <span class="card-icon">🔍</span>
        Search Documents
      </a>
      <a class="card" href="user.php">
        <span class="card-icon">📚</span>
        View All Documents
      </a>
    </div>

    <a href="logout.php" class="logout">Logout</a>
  </div>

</body>
</html>
