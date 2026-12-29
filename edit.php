<?php

require 'connect.php';

<<<<<<< HEAD



=======
>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
$id=filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($id === false || $id<1){
	header('Location: index.php');
	exit;
<<<<<<< HEAD
	}

	$stmt=$pdo->prepare('SELECT CourseName,Credits FROM  exam_courses WHERE CourseId=?');
	$stmt->execute([$id]);
	$courses=$stmt->fetch();

	if(!$courses){
		exit("No courses found");
	}
	$cname=$courses['CourseName'];
	$credit=$courses['Credits'];
	$error='';


	if($_SERVER['REQUEST_METHOD']==='POST'){
		$cname=trim($_POST['cname'] ?? '');
		$credit=trim($_POST['credit'] ?? '');
		if($cname === '' || mb_strlen($cname)>100){
			$error="letter shoudl start form 1 to 100";
		}elseif(!is_numeric($credit) || $credit<1){
			$error="credit shoudl be numbers only";
		}else{
			$stmt=$pdo->prepare('UPDATE exam_courses SET CourseName=?,Credits=? WHERE CourseId=?');
			$stmt->execute([$cname,$credit,$id]);
			header("Location: index.php");
			exit;
		}
	}
=======
}

$stmt=$pdo->prepare('SELECT ProductID ,ProductName ,Price FROM Products WHERE ProductID=?');
	$stmt->execute([$id]);
	$product=$stmt->fetch();
	if(!$product){
		exit('no products found');
	}
	$name=$product['ProductName'];
	$price=$product['Price'];
	$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
	$name=trim($_POST['productName'] ?? '');
	$price=trim($_POST['price'] ?? '');

if($name === '' || mb_strlen($name) > 100){
	$error='letters must more than 1 and less than 100';
}elseif(!is_numeric($price) || $price < 0){
	$error='price should not be less than 0 ';
}else{
$stmt=$pdo->prepare('UPDATE Products SET ProductName=? ,Price=? WHERE ProductID =?  ');
$stmt->execute([$name,$price,$id]);
header('Location: index.php');
exit;
}

}

>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
?>

<!DOCTYPE html>
<html>
<head>
<<<<<<< HEAD
<title>Edit Courses</title>
</head>
<body>
<h1>Course</h1>
<a href="tasks.php">tasks</a>

<form method="post">
  <label for="cname">Course name:</label><br>
  <input type="text" id="cname" name="cname" value="<?=htmlspecialchars($cname)?>"><br>
  <label for="credit">Credits:</label><br>
  <input type="number" id="credit" name="credit" value="<?=htmlspecialchars($credit)?>">
  <button>Submit</button>
</form>

=======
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
  <button>Submit</button>
</form>
<p><a href="index.php">Products</a></p>
>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
</body>
</html>