<?php

require 'config/db.php';
require 'includes/auth_check.php';

$stmt=$pdo->prepare(
"SELECT *
FROM orders
WHERE u_id=:u
ORDER BY o_id DESC"
);

$stmt->execute([
':u'=>$_SESSION['user_id']
]);

$orders=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5">

<h2 class="mb-4">

My Orders

</h2>

<?php if($orders):?>

<?php foreach($orders as $o):?>

<div class="card-ui mb-4">

<div class="d-flex justify-content-between">

<div>

<h5>

Order #<?=$o['o_id']?>

</h5>

<p>

<?=$o['created_at']?>

</p>

</div>

<div>

<strong>

<?=inr(
$o['total_amount']
)?>

</strong>

</div>

</div>

<hr>

<span
class="badge bg-success">

<?=h($o['status'])?>

</span>

</div>

<?php endforeach;?>

<?php else:?>

<div class="text-center">

<h3>

No orders yet

</h3>

<a
href="restaurants.php"
class="btn btn-brand">

Browse Food

</a>

</div>

<?php endif;?>

</div>

</body>
</html>