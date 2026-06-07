<?php

require '../config/db.php';

$tabId = (int)$_GET['tab_id'];

$query = $conn->query("
SELECT *
FROM slides
WHERE tab_id = $tabId
ORDER BY sort_order
");

$data = [];

while($row = $query->fetch_assoc()){
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);