<?php
require 'connect.php';

$search     = trim($_GET['search'] ?? '');
$categoryid = filter_var($_GET['categoryid'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$page       = max(1, (int) ($_GET['page'] ?? 1));
$perpage    = 10;

$categories = $pdo->query('SELECT categoryID, category_name FROM categories ORDER BY category_name')
    ->fetchAll(PDO::FETCH_ASSOC);

// Shared WHERE + params
$where  = ' WHERE 1=1';
$params = [];

if ($search !== '') {
    $where .= ' AND (b.title LIKE :search OR b.author_name LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

if ($categoryid > 0) {
    $where .= ' AND b.categoryID = :categoryid';
    $params[':categoryid'] = $categoryid;
}

// 1. Total matching rows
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
$offset = ($page - 1) * $perpage;

// 2. Current page rows
$sql = '
    SELECT c.categoryID, c.category_name, b.bookID, b.title, b.author_name, b.pages
    FROM categories AS c
    LEFT JOIN books AS b ON c.categoryID = b.categoryID
' . $where . '
    ORDER BY b.bookID DESC
    LIMIT :limit OFFSET :offset
';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perpage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

function pageUrl(int $p, string $search, int $categoryid): string {
    $q = ['page' => $p];
    if ($search !== '') {
        $q['search'] = $search;
    }
    if ($categoryid > 0) {
        $q['categoryid'] = $categoryid;
    }
    return 'index.php?' . http_build_query($q);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Books</title>
</head>
<body>

<a href="add.php">Add</a>

<form method="get" action="index.php">
  <input type="text" name="search" placeholder="Search title or author" value="<?= htmlspecialchars($search) ?>">

  <select name="categoryid">
    <option value="">All Categories</option>
    <?php foreach ($categories as $c): ?>
      <?php $cid = (int) $c['categoryID']; ?>
      <option value="<?= $cid ?>" <?= $cid === $categoryid ? 'selected' : '' ?>>
        <?= htmlspecialchars((string) $c['category_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Filter</button>
  <a href="index.php">Reset</a>
</form>

<table border="1">
  <tr>
    <th>Category</th>
    <th>Author</th>
    <th>Title</th>
    <th>Pages</th>
    <th>Action</th>
  </tr>
  <?php if (count($books) === 0): ?>
    <tr>
      <td colspan="5">No records found.</td>
    </tr>
  <?php else: ?>
    <?php foreach ($books as $b): ?>
      <tr>
        <td><?= htmlspecialchars((string) ($b['category_name'] ?? '')) ?></td>
        <td><?= htmlspecialchars((string) ($b['author_name'] ?? '')) ?></td>
        <td><?= htmlspecialchars((string) ($b['title'] ?? '')) ?></td>
        <td><?= htmlspecialchars((string) ($b['pages'] ?? '')) ?></td>
        <td>
          <?php if (!empty($b['bookID'])): ?>
            <a href="edit.php?id=<?= (int) $b['bookID'] ?>">edit</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php endif; ?>
</table>

<div>
  <?php if ($page > 1): ?>
    <a href="<?= htmlspecialchars(pageUrl($page - 1, $search, $categoryid)) ?>">Prev</a>
  <?php endif; ?>

  <?php for ($p = 1; $p <= $totalpages; $p++): ?>
    <?php if ($p === $page): ?>
      <strong><?= $p ?></strong>
    <?php else: ?>
      <a href="<?= htmlspecialchars(pageUrl($p, $search, $categoryid)) ?>"><?= $p ?></a>
    <?php endif; ?>
  <?php endfor; ?>

  <?php if ($page < $totalpages): ?>
    <a href="<?= htmlspecialchars(pageUrl($page + 1, $search, $categoryid)) ?>">Next</a>
  <?php endif; ?>
</div>

</body>
</html>