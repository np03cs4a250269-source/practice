<?php
require 'connect.php';

$id=filter_var($_GET['id'] ?? '' ,FILTER_VALIDATE_INT);
if($id === false){
    header("Location: index.php");
    exit;
}


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
?>
<!DOCTYPE html>
<html>
<head>
  <title>Page Title</title>
</head>
<body>
  <label for="author">Author:</label><br>
  <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>"><br><br>

  <label for="pages">Pages:</label><br>
  <input type="number" id="pages" name="pages" min="1" value="<?= htmlspecialchars($pages) ?>"><br><br>  
  <button type="submit">add</button>
</form>
</body>
</html>