<?php

require 'config/db.php';

header(
'Content-Type:application/json'
);

$id=$_GET['id'];

$stmt=$pdo->prepare(
"SELECT status
FROM orders
WHERE o_id=:id"
);

$stmt->execute([
':id'=>$id
]);

echo json_encode(
$stmt->fetch()
);