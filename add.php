<?php
require 'connect.php';


$name='';
$price='';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
	$name=trim($_POST['productName'] ?? '');
	$price=trim($_POST['price'] ?? '');

	if($name === '' || mb_strlen($name) > 100){
	$error='letters must more than 1 and less than 100';
}elseif(!is_numeric($price) || $price < 0){
	$error='price should not be less than 0 ';
}else{
$stmt=$pdo->prepare('INSERT INTO Products (ProductName,Price) VALUES (?,?) ');
$stmt->execute([$name,$price]);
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

<?php
if($error){
	echo htmlspecialchars($error);
}
?>
<form method="post">
  <label> Product name:</label><br>
  <input type="text" name="productName" value="<?=htmlspecialchars($name)?>"><br>
  <label> Price:</label><br>
  <input type="text" id="price" name="price" value="<?=htmlspecialchars($price)?>">
  <button>Add</button>
</form>
<p><a href="index.php">Products</a></p>
</body>
</html>