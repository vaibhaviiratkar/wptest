<?php
require '../config/db.php';

$result = $conn->query("
SELECT
slides.*,
tabs.title as tab_name
FROM slides
JOIN tabs
ON tabs.id = slides.tab_id
ORDER BY tab_id, sort_order
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Slides</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Manage Slides</h2>

<a href="add-slide.php" class="btn btn-success mb-3">
Add Slide
</a>

<a href="index.php" class="btn btn-secondary mb-3">
Back
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Tab</th>
<th>Badge</th>
<th>Title</th>
<th>Image</th>
<th>Order</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()) { ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['tab_name'] ?></td>

<td><?= $row['badge'] ?></td>

<td><?= $row['title'] ?></td>

<td><?= $row['image'] ?></td>

<td><?= $row['sort_order'] ?></td>

<td>

<a
href="edit-slide.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a
href="delete-slide.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>