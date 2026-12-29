<?php
require 'connect.php';

$name='';
$price='';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
	$name=trim($_POST['name'] ?? '');
	$price=trim($_POST['price'] ?? '');

if($name === '' || mb_strlen($name) > 100){
	$error ='set name till 100 character';
}elseif(!is_numeric($price) || $price < 0){
	$error ='price should be atleast 0 or more';
}else{
	$stmt=$pdo->prepare('INSERT INTO Products (ProductName, Price) VALUES(?,?)');

	$stmt->execute([$name,$price]);
	header('Location: products.php');
	exit;
}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
<title>Add product</title>
</head>
<body>
<h1>Add product</h1>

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
  <button>Add</button>
</form>
<p><a href="products.php">Products</a></p>

</body>
</html>