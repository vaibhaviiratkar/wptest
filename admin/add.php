<?php

require '../config/db.php';

if(isset($_POST['submit'])){

$title = $_POST['title'];
$icon = $_POST['icon'];

$conn->query("
INSERT INTO tabs(title,icon)
VALUES('$title','$icon')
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

<h2>Add Tab</h2>

<form method="post">

<input
type="text"
name="title"
class="form-control mb-3"
placeholder="Title"
required
>

<input
type="text"
name="icon"
class="form-control mb-3"
placeholder="Icon filename"
required
>

<button
class="btn btn-success"
name="submit">
Save
</button>

</form>

</div>

</body>
</html>