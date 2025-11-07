<?php
session_start();
include('includesdb.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$searchQuery = '';
$documents = [];

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $searchQuery = trim($_GET['q']);
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE approved = 1 AND (title LIKE ? OR author LIKE ? OR keywords LIKE ?)");
    $likeQuery = "%$searchQuery%";
    $stmt->execute([$likeQuery, $likeQuery, $likeQuery]);
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE approved = 1 ORDER BY year DESC");
    $stmt->execute();
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Dashboard - Documents</title>
<style>
 :root {
  --primary: #4f46e5;
  --primary-hover: #4338ca;
  --danger: #dc2626;
  --danger-hover: #b91c1c;
  --text-dark: #1f2937;
  --text-medium: #4b5563;
  --text-light: #9ca3af;
  --bg-light: #f9fafb;
  --bg-white: #ffffff;
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
  --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
  --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.15);
  --radius: 10px;
  --transition: all 0.3s ease;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: var(--bg-light);
  color: var(--text-dark);
  padding: 20px;
  line-height: 1.6;
}

.container {
  max-width: 1150px;
  margin: 0 auto;
}

h2 {
  font-size: 1.75rem;
  margin-bottom: 20px;
}

h3 {
  font-size: 1.25rem;
  margin-bottom: 20px;
  color: var(--primary);
}

/* Search Bar */
.search-bar {
  display: flex;
  flex-wrap: wrap;
  margin-bottom: 30px;
}

.search-bar input[type="text"] {
  flex: 1;
  padding: 12px 16px;
  font-size: 1rem;
  border: 2px solid #d1d5db;
  border-radius: var(--radius) 0 0 var(--radius);
  transition: var(--transition);
}

.search-bar input[type="text"]:focus {
  border-color: var(--primary);
  outline: none;
  box-shadow: 0 0 6px rgba(79, 70, 229, 0.3);
}

.search-bar button {
  background: var(--primary);
  color: white;
  border: none;
  padding: 0 24px;
  font-size: 1rem;
  border-radius: 0 var(--radius) var(--radius) 0;
  cursor: pointer;
  transition: var(--transition);
}

.search-bar button:hover {
  background: var(--primary-hover);
}

.clear-search {
  align-self: center;
  margin-left: 15px;
  color: var(--primary);
  text-decoration: none;
  font-weight: 600;
  transition: var(--transition);
}

.clear-search:hover {
  text-decoration: underline;
  color: var(--primary-hover);
}

/* Document Grid */
.documents-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 25px;
}

/* Document Card */
.doc-card {
  background: var(--bg-white);
  border-radius: var(--radius);
  box-shadow: var(--shadow-md);
  padding: 20px;
  display: flex;
  flex-direction: column;
  transition: var(--transition);
}

.doc-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-lg);
}

.doc-title {
  font-size: 1.2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: var(--text-dark);
}

.doc-info {
  font-size: 0.95rem;
  color: var(--text-medium);
  margin-bottom: 8px;
}

.doc-info strong {
  color: var(--text-dark);
}

.doc-keywords {
  font-size: 0.85rem;
  font-style: italic;
  color: var(--text-light);
  margin-bottom: 10px;
}

.doc-type {
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 15px;
  font-size: 0.9rem;
}

.doc-link {
  align-self: flex-start;
  background: var(--primary);
  color: white;
  text-decoration: none;
  padding: 10px 18px;
  border-radius: var(--radius);
  font-weight: 600;
  transition: var(--transition);
}

.doc-link:hover {
  background: var(--primary-hover);
}

.no-results {
  text-align: center;
  font-style: italic;
  color: var(--text-light);
  margin-top: 40px;
  font-size: 1.1rem;
}

/* Logout Button */
.logout-btn {
  display: inline-block;
  margin-top: 40px;
  padding: 12px 30px;
  font-weight: 600;
  color: white;
  background-color: var(--danger);
  border-radius: var(--radius);
  text-decoration: none;
  transition: var(--transition);
}

.logout-btn:hover {
  background-color: var(--danger-hover);
}

/* Back Link */
.back-link {
  display: inline-block;
  margin-top: 30px;
  font-weight: 600;
  color: var(--primary);
  text-decoration: none;
  transition: var(--transition);
}

.back-link:hover {
  color: var(--primary-hover);
  text-decoration: underline;
}

/* Mobile tweaks */
@media (max-width: 600px) {
  .search-bar {
    flex-direction: column;
  }

  .search-bar input[type="text"],
  .search-bar button {
    width: 100%;
    border-radius: var(--radius);
    margin-bottom: 10px;
  }

  .clear-search {
    margin-left: 0;
    margin-top: -10px;
  }
}

</style>
</head>
<body>

<div class="container">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['role']) ?></h2>

  <form method="GET" action="user.php" class="search-bar">
    <input type="text" name="q" placeholder="Search documents by title, author, or keywords..." value="<?= htmlspecialchars($searchQuery) ?>" />
    <button type="submit">Search</button>
    <?php if ($searchQuery): ?>
      <a href="user.php" class="clear-search" title="Clear Search">Clear</a>
    <?php endif; ?>
  </form>

  <?php if ($searchQuery): ?>
    <h3>Search results for "<?= htmlspecialchars($searchQuery) ?>"</h3>
    <?php if (count($documents) === 0): ?>
      <p class="no-results">No documents found matching your search.</p>
    <?php endif; ?>
  <?php else: ?>
    <h3>All Documents</h3>
  <?php endif; ?>

  <div class="documents-grid">
    <?php foreach ($documents as $doc): ?>
      <div class="doc-card">
        <div class="doc-title"><?= htmlspecialchars($doc['title']) ?></div>
        <div class="doc-info"><strong>Author:</strong> <?= htmlspecialchars($doc['author']) ?></div>
        <div class="doc-info"><strong>Course:</strong> <?= htmlspecialchars($doc['course']) ?></div>
        <div class="doc-info"><strong>Year:</strong> <?= htmlspecialchars($doc['year']) ?></div>
        <div class="doc-keywords"><strong>Keywords:</strong> <?= htmlspecialchars($doc['keywords']) ?></div>
        <div class="doc-type"><?= htmlspecialchars($doc['type']) ?></div>
        <a href="<?= htmlspecialchars($doc['filepath']) ?>" target="_blank" class="doc-link" download>Download / View Document</a>
      </div>
    <?php endforeach; ?>
  </div>

  <a class="back-link" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
