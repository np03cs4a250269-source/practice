<?php
require 'connect.php';


$id=filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($id=== false || $id<1){
		header('Location: products.php');
		exit;
	}

		$stmt=$pdo->prepare('SELECT * FROM Products WHERE ProductID = ?');
		$stmt->execute([$id]);
		$product=$stmt->fetch();
		if(!$product){
			
			exit("Product not found");
		}
		$name=$product['ProductName'];
		$price=$product['Price'];
		$error='';

		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			$name=trim($_POST['name'] ?? '')
			$price=trim($_POST['price'] ?? '');

			if($name === '' || mb_strlen($name) > 100){
				$error ='set name till 100 character';
			}elseif(!is_numeric($price) || $price < 0){
				$error ='price should be atleast 0 or more';
			}else{
				$stmt=$pdo->prepare('UPDATE Products SET ProductName=? , Price=? WHERE ProductID=?');
				$stmt->execute([$name,$price,$id]);
				header('Location: products.php');
				exit;
}

		}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
<title>Edit product</title>
</head>
<body>
<h1>Edit product</h1>

<?php
if($error){
	echo htmlspecialchars($error);
}
?>

<form method="post">
  <label>Product name:</label><br>
  <input type="text"  name="name" value="<?= htmlspecialchars($name)?>"><br>
  <label>price:</label><br>
  <input type="text"  name="price" value="<?= htmlspecialchars($price)?>">
  <button>Save</button>
</form>
<p><a href="products.php">Products</a></p>

</body>
</html>