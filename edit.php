<?php
require 'connect.php';

$id=filter_var($_GET['id'] ?? '' ,FILTER_VALIDATE_INT);
if($id === false){
    header("Location: index.php");
    exit;
}

$categories = $pdo->query('SELECT categoryID, category_name FROM categories ORDER BY category_name')
    ->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare('SELECT title, author_name,pages,categoryID FROM books WHERE bookID= :bookid ');
$stmt->bindValue(':bookid',$id,PDO::PARAM_INT);
$stmt->execute();
$books=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$books){
    exit("no such book");
}
$title = $books['title'];
$author = $books['author_name'];
$categoryid = $books['categoryID'];
$pages = $books['pages'];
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
            UPDATE books SET title= :title , author_name= :author , pages= :pages , categoryID = :categoryid WHERE bookID= :id
        ');
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':author', $author, PDO::PARAM_STR);
        $stmt->bindValue(':pages', $pages, PDO::PARAM_INT);
        $stmt->bindValue(':categoryid', $categoryid, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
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
  <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"><br>

  <label for="author">Author:</label><br>
  <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>"><br><br>

  <label for="pages">Pages:</label><br>
  <input type="number" id="pages" name="pages" min="1" value="<?= htmlspecialchars($pages) ?>"><br><br>

  <label for="categoryid">Category:</label><br>
  <select name="categoryID" id="categoryid" required>
    <option value="">Select</option>
    <?php foreach ($categories as $c): ?>
<option value="<?= (int) $c['categoryID'] ?>" <?= ((int) $c['categoryID'] === (int) $categoryid) ? 'selected' : '' ?>>
        <?= htmlspecialchars((string) $c['category_name']) ?>
      </option>    <?php endforeach; ?>
  </select><br><br>

  <button type="submit">add</button>
</form>
</body>
</html>