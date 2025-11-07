<?php
session_start();
include('includesdb.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
   /* Reset */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
}

body, html {
  height: 100%;
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 16px;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.container {
  background: #fff;
  padding: 40px 50px;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
  width: 350px;
  text-align: center;
  animation: fadeIn 0.6s ease forwards;
}

h2 {
  margin-bottom: 30px;
  font-weight: 700;
  color: #222;
  font-size: 28px;
  letter-spacing: 1px;
}

.error {
  background-color: #ffdddd;
  border: 1px solid #ff5c5c;
  color: #d8000c;
  padding: 10px 15px;
  margin-bottom: 20px;
  border-radius: 6px;
  font-weight: 600;
  text-align: left;
}

form input[type="text"],
form input[type="password"] {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 20px;
  border: 1.8px solid #ddd;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

form input[type="text"]:focus,
form input[type="password"]:focus {
  outline: none;
  border-color: #2575fc;
  box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
}

button[type="submit"] {
  width: 100%;
  padding: 14px;
  background-color: #2575fc;
  border: none;
  border-radius: 8px;
  color: white;
  font-weight: 700;
  font-size: 18px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
  background-color: #1a54d9;
}

.register {
  margin-top: 20px;
  font-size: 14px;
  color: #555;
}

.register a {
  color: #2575fc;
  text-decoration: none;
  font-weight: 600;
}

.register a:hover {
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 400px) {
  .container {
    width: 90%;
    padding: 30px 20px;
  }

  h2 {
    font-size: 24px;
  }

  button[type="submit"] {
    font-size: 16px;
    padding: 12px;
  }
}

  </style>
</head>
<body>

<div class="container">
  <h2>Login</h2>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="username" required placeholder="Username">
    <input type="password" name="password" required placeholder="Password">
    <button type="submit">Login</button>
  </form>

  <div class="register">
    Don’t have an account? <a href="register.php">Register here</a>
  </div>
</div>

</body>
</html>
