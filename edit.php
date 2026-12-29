<?php

require 'connect.php';




$id=filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($id === false || $id<1){
	header('Location: index.php');
	exit;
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
?>

<!DOCTYPE html>
<html>
<head>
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

</body>
</html>