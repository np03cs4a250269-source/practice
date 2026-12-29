<?php
<<<<<<< HEAD

require 'connect.php';

$stmt=$pdo->query('SELECT * FROM exam_courses ORDER BY CourseId');
$courses=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
<h1>Course</h1>
<a href="tasks.php">tasks</a>

<table id="table">
  <tr>
    <th>Course</th>
    <th>Credit</th>
  </tr>
  <?php foreach ($courses as $c) :?>
  <tr>
    <td><?=htmlspecialchars($c['CourseName'])?></td>
    <td><?=htmlspecialchars($c['Credits'])?></td>
    <td><a href="edit.php?id=<?= (int) $c['CourseID'] ?>">Edit</a></td>
    <td><a href="delete.php?id=<?= (int) $c['CourseID'] ?>">Delete</a></td>


  </tr>
    <?php endforeach ?>

=======
require 'connect.php';


$stmt=$pdo->query('SELECT * FROM Products ORDER BY ProductID');
$prodcuts=$stmt->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
</head>
<body>
  <p><a href="add.php">Add Product</a></p>
<table>
  <tr>
    <th>Product Name</th>
    <th>Price</th>
  </tr>
  <?php foreach ($prodcuts as $p) :?>
  <tr>
    <td><?=htmlspecialchars($p['ProductName'])?> </td>
    <td><?=htmlspecialchars($p['Price'])?></td>
    <td><a href="edit.php?id=<?=(int) $p['ProductID']?>">Edit</a></td>
    <td><a href="delete.php?id=<?= (int)$p['ProductID']?>">Delete</a></td>

  </tr>
  <?php endforeach ?>
>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
</table>

</body>
</html>