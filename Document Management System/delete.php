<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

include('includesdb.php');

$message = '';
$success = false;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch file path before deleting from DB
    $stmt = $pdo->prepare("SELECT filepath FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch();

    if ($doc) {
        $file = $doc['filepath'];
        if (file_exists($file)) {
            unlink($file);
        }

        // Delete record from database
        $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ?");
        $stmt->execute([$id]);

        $message = "Document has been successfully deleted.";
        $success = true;
    } else {
        $message = "Document not found.";
    }
} else {
    $message = "No document ID specified.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Document</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f4f6f8;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      width: 100%;
      text-align: center;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    .message {
      padding: 15px;
      border-radius: 8px;
      font-weight: 600;
      margin-bottom: 25px;
    }

    .success {
      background: #e6f4ea;
      color: #188038;
      border: 1px solid #a3d9a5;
    }

    .error {
      background: #fdecea;
      color: #d93025;
      border: 1px solid #f8bbd0;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #667eea;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #5563c1;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Delete Document</h2>

  <div class="message <?= $success ? 'success' : 'error' ?>">
    <?= htmlspecialchars($message) ?>
  </div>

  <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

</body>
</html>
