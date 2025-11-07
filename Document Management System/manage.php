<?php
session_start();
if ($_SESSION['role'] !== 'admin') die("Access denied.");
include('includesdb.php');

$docs = $pdo->query("SELECT * FROM documents ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Documents</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 3rem auto;
      padding: 2rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 2rem;
    }

    .doc-card {
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 1.25rem;
      margin-bottom: 1rem;
      background: #fafafa;
    }

    .doc-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: #333;
    }

    .doc-meta {
      font-size: 0.95rem;
      color: #666;
      margin-bottom: 1rem;
    }

    .actions {
      display: flex;
      gap: 1rem;
    }

    .btn {
      padding: 0.5rem 1rem;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.95rem;
      transition: background 0.3s ease;
      display: inline-block;
    }

    .btn-edit {
      background: #4caf50;
      color: white;
    }

    .btn-edit:hover {
      background: #43a047;
    }

    .btn-delete {
      background: #e53935;
      color: white;
    }

    .btn-delete:hover {
      background: #c62828;
    }

    .back-link {
      display: inline-block;
      margin-top: 2rem;
      text-decoration: none;
      color: #667eea;
      font-weight: 600;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Manage Documents</h2>

  <?php if (count($docs) === 0): ?>
    <p>No documents found.</p>
  <?php else: ?>
    <?php foreach ($docs as $doc): ?>
      <div class="doc-card">
        <div class="doc-title"><?= htmlspecialchars($doc['title']) ?></div>
        <div class="doc-meta">
          <?= htmlspecialchars($doc['course']) ?> &middot;
          <?= htmlspecialchars($doc['year']) ?> &middot;
          Type: <?= htmlspecialchars($doc['type']) ?>
        </div>
        <div class="actions">
          <a class="btn btn-edit" href="edit.php?id=<?= $doc['id'] ?>">Edit</a>
          <a class="btn btn-delete" href="delete.php?id=<?= $doc['id'] ?>" onclick="return confirm('Are you sure you want to delete this document?')">Delete</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <a class="back-link" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
