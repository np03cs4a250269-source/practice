<?php
require 'connect.php';

$id=filter_var($_GET['id'] ?? '',FILTER_VALIDATE_INT);
if($id === false || $id<1){
	header('Location: products.php');
	exit;
}

$error='';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
	try{
		$stmt=$pdo->('DELETE FROM Products WHERE ProductID=?');
		$stmt->execute([$id]);
		header('Location: products.php');
	exit;
	}catch(PDOException $e){
		$error='Cannot delete this product (it may be in an order).';
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
<title>Delete product</title>
</head>
<body>
<h1>Delete product</h1>

<?php
if(!$error){
	echo '<p>htmlspecialchars($error)</p>';
}
?>

<p>Are you sure you want to delete this product?</p>

<form method="post">
  
  <button>Yes</button>
</form>
<p><a href="products.php">Cancel</a></p>

</body>
</html>