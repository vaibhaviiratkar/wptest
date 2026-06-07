<?php

require '../config/db.php';

$id = (int)$_GET['id'];

$conn->query("
DELETE FROM slides
WHERE id=$id
");

header("Location:slides.php");
exit;