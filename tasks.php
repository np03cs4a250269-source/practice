<?php

require 'connect.php';

$cname='';
$credit=[];
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $cname=trim($_POST['cname'] ?? '');
  $credit=trim($_POST['credit'] ?? '');

if($cname === '' || mb_strlen($cname)>100){
  $error="letter shoudl start form 1 to 100";
}elseif(!is_numeric($credit) || $credit<1){
  $error="credit shoudl be numbers only";
}else{
$stmt=$pdo->prepare('INSERT INTO exam_courses (CourseName, Credits)VALUES (?,?)');
$stmt->execute([$cname,$credit]);
header("Location: index.php");
exit;
}



}
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>
<h1>Add Course</h1>
<a href="tasks.php">tasks</a>

<form method="post" id="form">
  <label for="cname">Course name:</label><br>
  <input type="text" id="cname" name="cname"><br>
  <label for="credit">Credits:</label><br>
  <input type="number" id="credit" name="credit">
  <button>Add</button>
</form>

</body>
</html>