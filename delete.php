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


	if($_SERVER['REQUEST_METHOD']==='POST'){

			$stmt=$pdo->prepare('DELETE FROM exam_courses WHERE CourseId=?');
			$stmt->execute([$id]);
			header("Location: index.php");
			exit;
		}
=======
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

>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
?>

<!DOCTYPE html>
<html>
<head>
<<<<<<< HEAD
<title>Courses</title>
</head>
<body>
<h1>Delete Course</h1>
<a href="tasks.php">tasks</a>

<p>Are you sure u want to delete this</p>
<form method="post">
  <button>yes</button>
  <p><a href="index.php">Cancel</a></p>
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

<p>Do u really wnt to delete this</p>
<form method="post">
  <button>Yes</button>
  <p><a href="index.php">Cancel</a></p>
</form>
>>>>>>> c12cdb2114a0b4a41337342ed9304286ec749fca
</body>
</html>