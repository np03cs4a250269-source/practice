<?php

require 'connect.php';

$id=filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($id === false || $id<1){
	header('Location: index.php');
	exit;
}

	$error='';

	

if($_SERVER['REQUEST_METHOD']==='POST'){

try {
	$stmt=$pdo->prepare('DELETE FROM Products WHERE ProductID=?');
$stmt->execute([$id]);
header('Location: index.php');
exit;
} catch (PDOException $e) {
	$error='Cannot delete this product (it may be in an order).';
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

<p>Do u really wnt to delete this</p>
<form method="post">
  <button>Yes</button>
  <p><a href="index.php">Cancel</a></p>
</form>
</body>
</html>