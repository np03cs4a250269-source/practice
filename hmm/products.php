<?php
require 'connect.php';

$stmt=$pdo->query('SELECT * FROM Products ORDER BY ProductID');
$product = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
<title>Product</title>
</head>
<body>
<h1>Products</h1>
<table>
  <tr>
    <th>Name</th>
    <th>Price</th>
    <th>Actions</th>
  </tr>
<?php foreach ($product as $p) :?>
	<tr>
    <td><?= htmlspecialchars($p['ProductName'])?></td>
    <td><?= htmlspecialchars($p['Price'])?></td>
    <td>
    	<a href="edit.php?id=<?= (int) $p['ProductID']?>">Edit</a>
    	  <a href="delete.php?id=<?= (int) $p['ProductID']?>">Delete</a>

    </td>
  </tr>
<?php endforeach;?>

</table>
<p><a href="add.php">Add Products</a></p>

</body>
</html>