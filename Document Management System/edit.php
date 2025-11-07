<?php
session_start();
if ($_SESSION['role'] !== 'admin') die("Access denied.");
include('includesdb.php');

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE documents SET title=?, author=?, course=?, year=?, keywords=?, type=? WHERE id=?");
    $stmt->execute([
        $_POST['title'], $_POST['author'], $_POST['course'],
        $_POST['year'], $_POST['keywords'], $_POST['type'], $id
    ]);
    $success = "Document updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Document</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
   :root {
  --primary: #4f46e5;
  --primary-hover: #4338ca;
  --text-dark: #1f2937;
  --text-medium: #4b5563;
  --text-light: #9ca3af;
  --bg-light: #f9fafb;
  --bg-white: #ffffff;
  --radius: 10px;
  --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  --success-bg: #e6f4ea;
  --success-text: #188038;
  --success-border: #a3d9a5;
  --transition: all 0.3s ease;
}

* {
  box-sizing: border-box;
  font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background: var(--bg-light);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 60px 20px;
}

.form-container {
  background: var(--bg-white);
  padding: 40px 35px;
  border-radius: var(--radius);
  max-width: 520px;
  width: 100%;
  box-shadow: var(--shadow);
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  color: var(--text-dark);
  font-size: 26px;
}

form {
  display: flex;
  flex-direction: column;
}

label {
  margin-bottom: 6px;
  font-weight: 600;
  color: var(--text-medium);
}

input[type="text"],
input[type="number"],
select {
  padding: 12px 14px;
  border: 1.5px solid #d1d5db;
  border-radius: var(--radius);
  margin-bottom: 18px;
  font-size: 15px;
  color: var(--text-dark);
  background: white;
  transition: var(--transition);
}

input:focus,
select:focus {
  border-color: var(--primary);
  outline: none;
  box-shadow: 0 0 6px rgba(79, 70, 229, 0.15);
}

button {
  padding: 12px;
  background-color: var(--primary);
  color: white;
  font-weight: 600;
  border: none;
  border-radius: var(--radius);
  font-size: 16px;
  cursor: pointer;
  transition: var(--transition);
}

button:hover {
  background-color: var(--primary-hover);
}

.success {
  background: var(--success-bg);
  color: var(--success-text);
  padding: 12px;
  border: 1px solid var(--success-border);
  border-radius: var(--radius);
  margin-bottom: 20px;
  text-align: center;
  font-weight: 600;
}

.back-link {
  display: inline-block;
  margin-top: 25px;
  color: var(--primary);
  text-decoration: none;
  font-weight: 600;
  transition: var(--transition);
}

.back-link:hover {
  color: var(--primary-hover);
  text-decoration: underline;
}

@media (max-width: 500px) {
  .form-container {
    padding: 30px 20px;
  }

  h2 {
    font-size: 22px;
  }

  button {
    font-size: 15px;
  }
}

  </style>
</head>
<body>

<div class="form-container">
  <h2>Edit Document</h2>

  <?php if ($success): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label for="title">Title</label>
    <input id="title" name="title" value="<?= htmlspecialchars($doc['title']) ?>" required>

    <label for="author">Author</label>
    <input id="author" name="author" value="<?= htmlspecialchars($doc['author']) ?>" required>

    <label for="course">Course</label>
    <input id="course" name="course" value="<?= htmlspecialchars($doc['course']) ?>" required>

    <label for="year">Year</label>
    <input id="year" name="year" value="<?= htmlspecialchars($doc['year']) ?>" type="number" required>

    <label for="keywords">Keywords</label>
    <input id="keywords" name="keywords" value="<?= htmlspecialchars($doc['keywords']) ?>" required>

    <label for="type">Type</label>
    <select id="type" name="type" required>
      <option value="Research Paper" <?= $doc['type'] === 'Research Paper' ? 'selected' : '' ?>>Research Paper</option>
      <option value="Thesis" <?= $doc['type'] === 'Thesis' ? 'selected' : '' ?>>Thesis</option>
      <option value="Feasibility Study" <?= $doc['type'] === 'Feasibility Study' ? 'selected' : '' ?>>Feasibility Study</option>
      <option value="Case Analysis" <?= $doc['type'] === 'Case Analysis' ? 'selected' : '' ?>>Case Analysis</option>
      <option value="Narrative Report" <?= $doc['type'] === 'Narrative Report' ? 'selected' : '' ?>>Narrative Report</option>
    </select>

    <button type="submit">Update</button>
  </form>
  <a class="back-link" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
