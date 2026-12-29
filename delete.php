<?php

require 'connect.php';


$id=filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($id === false || $id<1){
	header('Location: index.php');
	exit;
	}


	if($_SERVER['REQUEST_METHOD']==='POST'){

			$stmt=$pdo->prepare('DELETE FROM exam_courses WHERE CourseId=?');
			$stmt->execute([$id]);
			header("Location: index.php");
			exit;
		}
?>

<!DOCTYPE html>
<html>
<head>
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

</body>
</html>