<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

include('includesdb.php');

$uploadMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $keywords = $_POST['keywords'];
    $type = $_POST['type'];
    $file = $_FILES['file'];

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $filename = basename($file['name']);
    $filename = preg_replace("/[^a-zA-Z0-9\.\-_]/", "_", $filename);
    $destination = 'uploads/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $stmt = $pdo->prepare("INSERT INTO documents (title, author, course, year, keywords, type, filepath, uploaded_by, approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$title, $author, $course, $year, $keywords, $type, $destination, $_SESSION['user_id']]);
        $uploadMessage = "<div class='success'>✅ Document uploaded successfully.</div>";
    } else {
        $uploadMessage = "<div class='error'>❌ Failed to upload file.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upload Document</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 3rem auto;
      padding: 2rem 2.5rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 2rem;
    }

    label {
      display: block;
      margin-bottom: 0.3rem;
      font-weight: 600;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select {
      width: 100%;
      padding: 0.75rem 1rem;
      margin-bottom: 1.25rem;
      border: 1.5px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }

    input:focus,
    select:focus {
      border-color: #667eea;
      outline: none;
      box-shadow: 0 0 8px rgba(102, 126, 234, 0.3);
    }

    button {
      width: 100%;
      padding: 0.75rem;
      background: #667eea;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #5563c1;
    }

    .success, .error {
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      font-weight: 600;
      text-align: center;
    }

    .success {
      background-color: #e6f4ea;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    .error {
      background-color: #fce8e6;
      color: #d93025;
      border: 1px solid #f8bbd0;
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
  <h2>Upload Document</h2>

  <?php echo $uploadMessage; ?>

  <form method="POST" enctype="multipart/form-data" novalidate>
    <label for="title">Title</label>
    <input name="title" id="title" placeholder="Document Title" required>

    <label for="author">Author</label>
    <input name="author" id="author" placeholder="Author Name" required>

    <label for="course">Course</label>
    <input name="course" id="course" placeholder="Related Course" required>

    <label for="year">Year</label>
    <input name="year" id="year" type="number" placeholder="Year of Completion" required min="2000" max="2099">

    <label for="keywords">Keywords</label>
    <input name="keywords" id="keywords" placeholder="Comma-separated keywords" required>

    <label for="type">Type</label>
    <select name="type" id="type" required>
        <option value="">-- Select Type --</option>
        <option value="Research Paper">Research Paper</option>
        <option value="Thesis">Thesis</option>
        <option value="Feasibility Study">Feasibility Study</option>
        <option value="Case Analysis">Case Analysis</option>
        <option value="Narrative Report">Narrative Report</option>
    </select>

    <label for="file">Select File</label>
    <input type="file" name="file" id="file" required>

    <button type="submit">Upload</button>
  </form>

  <a class="back-link" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
