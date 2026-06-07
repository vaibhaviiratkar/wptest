<?php
require '../config/db.php';

$tabs = $conn->query("SELECT * FROM tabs ORDER BY id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Tabs</h2>
        <a href="add.php" class="btn btn-primary mb-3">
        Add New
        </a>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Icon</th>
                <th>Action</th>
            </tr>
            <?php while($row=$tabs->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['title'] ?></td>
                <td><?= $row['icon'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                    Edit
                    </a>

                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                    Delete
                    </a>
                </td>
            </tr>
               
                <?php } ?>
                 <a href="slides.php" class="btn btn-success">
                Manage Slides
                </a>
        </table>
    </div>
</body>
</html>