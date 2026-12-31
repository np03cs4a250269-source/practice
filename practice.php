<?php

require 'connect.php';

$search=trim($_GET['search'] ?? '');
$categoryid=filter_var($_GET['categoryid'] ?? '' ,FILTER_VALIDATE_INT) ?: 0;
$page=max(1,(int) ($_GET['page'] ??  1));
$perpage=10;


$categories=$pdo->query('SELECT categoryID,category_name FROM categories ORDER BY category_name')
->fetchAll(PDO::FETCH_ASSOC)
;

$where='WHERE 1=1';
$params=[];

if($search !== ''){
	$where .= ' AND (b.title LIKE :search OR b.author_name LIKE :search)';
	$params[':search']='%'.$search.'%';
}

if($categoryid>0){
	$where .= ' AND b.categoryID = :categoryid';
	$params[':categoryid']=$categoryid;
}

$countSql = '
    SELECT COUNT(*)
    FROM categories AS c
    LEFT JOIN books AS b ON c.categoryID = b.categoryID
' . $where;
$count = $pdo->prepare($countSql);
$count->execute($params);
$totalRows  = (int) $count->fetchColumn();
$totalpages = max(1, (int) ceil($totalRows / $perpage));

if ($page > $totalpages) {
    $page = $totalpages;
}

$offset=($page-1)*$perpage;


$sql='SELECT c.categoryID ,c.category_name ,b.title, b.author_name ,b.pages FROM categories AS c LEFT JOIN books AS b ON c.categoryID = b.categoryID ' .$where. ' ORDER BY b.bookID DESC LIMIT :limit OFFSET :offset ';
$stmt=$pdo->prepare($sql);
foreach($params as $key=>$val){
	$stmt->bindValue($key ,$val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit',$perpage,PDO::PARAM_INT);
$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);
$stmt->execute();

$books=$stmt->fetchAll(PDO::FETCH_ASSOC);


function pageURL(int $p,string $search, int $categoryid): string{
	$q=['page'=>$p];
if($search !==''){
	$q['search']=$search;
}
if($categoryid >0){
	$q['categoryid']=$categoryid;
}
 return 'index.php?' . http_build_query($q);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
</head>
<body>

<form  method="get" action="index.php">
  <input type="text" id="search" name="search" placeholder="add ur place holder" value="<?=htmlspecialchars($search)?>"><br>

  <select name="categoryid">
  	<option value="">All categories</option>
  	<?php foreach($categories as $c):?>
  	<option value="<?= (int) $c['categoryID'] ?>" <?= ((int) $c['categoryID'] === (int) $categoryid) ? 'selected' : '' ?>>
        <?= htmlspecialchars((string) $c['category_name']) ?>
      </option>   
       <?php endforeach; ?>
  </select>
<button>Filer</button>
<a href="index.php">Reset</a>
</form>

</body>
</html>





















