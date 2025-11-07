<?php
include('includesdb.php');

$searchResults = [];
$query = '';

if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $query = trim($_GET['q']);
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE title LIKE ? OR author LIKE ? OR keywords LIKE ?");
    $likeQuery = "%$query%";
    $stmt->execute([$likeQuery, $likeQuery, $likeQuery]);
    $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Documents</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 800px;
      margin: 3rem auto;
      padding: 2rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    h2 {
      text-align: center;
      margin-bottom: 2rem;
      color: #333;
    }

    form {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    input[type="text"] {
      flex: 1;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      border-radius: 8px;
      border: 1.5px solid #ccc;
      transition: border-color 0.3s ease;
    }

    input[type="text"]:focus {
      border-color: #667eea;
      outline: none;
    }

    button {
      padding: 0.75rem 1.25rem;
      background-color: #667eea;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #5563c1;
    }

    .doc-result {
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 1rem;
      margin-bottom: 1rem;
      background: #fafafa;
    }

    .doc-title {
      font-size: 1.1rem;
      font-weight: bold;
      margin-bottom: 0.25rem;
      color: #333;
    }

    .doc-meta {
      font-size: 0.95rem;
      color: #555;
    }

    .no-results {
      color: #d93025;
      text-align: center;
      font-weight: 600;
    }

    .back-link {
      display: block;
      margin-top: 2rem;
      text-align: center;
      text-decoration: none;
      color: #667eea;
      font-weight: 600;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 600px) {
      form {
        flex-direction: column;
      }

      button {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Search Documents</h2>

  <form method="GET" action="search.php">
    <input type="text" name="q" placeholder="Search documents..." value="<?= htmlspecialchars($query) ?>" required>
    <button type="submit">Search</button>
  </form>

  <?php if (!empty($searchResults)): ?>
    <?php foreach ($searchResults as $doc): ?>
      <div class="doc-result">
        <div class="doc-title"><?= htmlspecialchars($doc['title']) ?></div>
        <div class="doc-meta">
          Author: <?= htmlspecialchars($doc['author']) ?> &middot;
          Year: <?= htmlspecialchars($doc['year']) ?> &middot;
          Type: <?= htmlspecialchars($doc['type']) ?>
        </div>
      </div>
    <?php endforeach; ?>

  <?php elseif ($query !== ''): ?>
    <p class="no-results">No documents found for "<?= htmlspecialchars($query) ?>"</p>
  <?php endif; ?>

  <a class="back-link" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
