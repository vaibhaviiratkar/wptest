<?php

require '../config/db.php';

$id = (int)$_GET['id'];

$slide = $conn->query("
SELECT *
FROM slides
WHERE id=$id
")->fetch_assoc();

$tabs = $conn->query("
SELECT *
FROM tabs
");

if(isset($_POST['submit'])){

$tab_id = $_POST['tab_id'];
$badge = $_POST['badge'];
$title = $_POST['title'];
$button_text = $_POST['button_text'];
$sort_order = $_POST['sort_order'];

$image = $slide['image'];

if(!empty($_FILES['image']['name'])){

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../assets/images/".$image
);
}

$conn->query("
UPDATE slides
SET
tab_id='$tab_id',
badge='$badge',
title='$title',
button_text='$button_text',
image='$image',
sort_order='$sort_order'
WHERE id=$id
");

header("Location:slides.php");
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

<h2>Edit Slide</h2>

<form method="post" enctype="multipart/form-data">

<select
name="tab_id"
class="form-control mb-3">

<?php while($tab=$tabs->fetch_assoc()){ ?>

<option
value="<?= $tab['id'] ?>"
<?= $slide['tab_id']==$tab['id'] ? 'selected' : '' ?>>

<?= $tab['title'] ?>

</option>

<?php } ?>

</select>

<input
type="text"
name="badge"
value="<?= htmlspecialchars($slide['badge']) ?>"
class="form-control mb-3">

<textarea
name="title"
class="form-control mb-3"><?= htmlspecialchars($slide['title']) ?></textarea>

<input
type="text"
name="button_text"
value="<?= htmlspecialchars($slide['button_text']) ?>"
class="form-control mb-3">

<input
type="number"
name="sort_order"
value="<?= $slide['sort_order'] ?>"
class="form-control mb-3">

<p>
Current Image:
<strong><?= $slide['image'] ?></strong>
</p>

<input
type="file"
name="image"
class="form-control mb-3">

<button
type="submit"
name="submit"
class="btn btn-primary">

Update

</button>

</form>

</div>

</body>
</html>