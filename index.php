<?php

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

</table>

</body>
</html>