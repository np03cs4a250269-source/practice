<?php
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
</table>

</body>
</html>