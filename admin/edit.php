<?php

require '../config/db.php';

$id = $_GET['id'];

$data = $conn->query("
SELECT * FROM tabs WHERE id=$id
")->fetch_assoc();

if(isset($_POST['submit'])){

$title = $_POST['title'];
$icon = $_POST['icon'];

$conn->query("
UPDATE tabs
SET title='$title',
icon='$icon'
WHERE id=$id
");

header("Location:index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<form method="post">

<input
type="text"
name="title"
value="<?= $data['title'] ?>"
class="form-control mb-3"
>

<input
type="text"
name="icon"
value="<?= $data['icon'] ?>"
class="form-control mb-3"
>

<button
class="btn btn-primary"
name="submit">
Update
</button>

</form>

</div>

</body>
</html>