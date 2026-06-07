<?php

require '../config/db.php';

$tabs = $conn->query("SELECT * FROM tabs");

if(isset($_POST['submit'])){

$tab_id = $_POST['tab_id'];
$badge = $_POST['badge'];
$title = $_POST['title'];
$button_text = $_POST['button_text'];
$sort_order = $_POST['sort_order'];

$image = $_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../assets/images/".$image
);

$conn->query("
INSERT INTO slides
(tab_id,badge,title,button_text,image,sort_order)
VALUES
(
'$tab_id',
'$badge',
'$title',
'$button_text',
'$image',
'$sort_order'
)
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

<h2>Add Slide</h2>

<form method="post" enctype="multipart/form-data">

<select
name="tab_id"
class="form-control mb-3"
required>

<option value="">
Select Tab
</option>

<?php while($tab=$tabs->fetch_assoc()){ ?>

<option value="<?= $tab['id'] ?>">
<?= $tab['title'] ?>
</option>

<?php } ?>

</select>

<input
type="text"
name="badge"
class="form-control mb-3"
placeholder="Badge">

<textarea
name="title"
class="form-control mb-3"
placeholder="Title"
required></textarea>

<input
type="text"
name="button_text"
value="Learn More"
class="form-control mb-3">

<input
type="number"
name="sort_order"
value="1"
class="form-control mb-3">

<input
type="file"
name="image"
class="form-control mb-3"
required>

<button
type="submit"
name="submit"
class="btn btn-success">

Save

</button>

</form>

</div>

</body>
</html>