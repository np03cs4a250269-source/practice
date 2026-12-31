<?php
require 'connect.php';

$categories = $pdo->query('SELECT categoryID, category_name FROM categories ORDER BY category_name')
    ->fetchAll(PDO::FETCH_ASSOC);

$title = '';
$author = '';
$categoryid = '';
$pages = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $categoryid = filter_var($_POST['categoryID'] ?? '', FILTER_VALIDATE_INT);
    $pages = filter_var($_POST['pages'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $error = 'invalid title';
    } elseif ($author === '' || mb_strlen($author) > 100) {
        $error = 'invalid author';
    } elseif (!$pages || $pages <= 0) {
        $error = 'invalid page';
    } elseif (!$categoryid || $categoryid <= 0) {
        $error = 'invalid categoryid';
    } else {
        $stmt = $pdo->prepare('
            INSERT INTO books (title, author_name, pages, categoryID)
            VALUES (:title, :author, :pages, :categoryid)
        ');
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':author', $author, PDO::PARAM_STR);
        $stmt->bindValue(':pages', $pages, PDO::PARAM_INT);
        $stmt->bindValue(':categoryid', $categoryid, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Page Title</title>
</head>
<body>
<?php if ($error !== ''): ?>
  <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title" required><br>

  <label for="author">Author:</label><br>
  <input type="text" id="author" name="author" required><br><br>

  <label for="pages">Pages:</label><br>
  <input type="number" id="pages" name="pages" min="1" required><br><br>

  <label for="categoryid">Category:</label><br>
  <select name="categoryID" id="categoryid" required>
    <option value="">Select</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int) $c['categoryID'] ?>"><?= htmlspecialchars((string) $c['category_name']) ?></option>
    <?php endforeach; ?>
  </select><br><br>

  <button type="submit">add</button>
</form>
</body>
</html>