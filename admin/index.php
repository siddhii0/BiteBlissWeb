<?php
include 'includes/admin_navbar.php';

$orders=$pdo->query(
"SELECT COUNT(*) c FROM orders"
)->fetch();

$revenue=$pdo->query(
"SELECT SUM(total_amount) t FROM orders"
)->fetch();

$restaurants=$pdo->query(
"SELECT COUNT(*) c FROM restaurant"
)->fetch();

$pending=$pdo->query(
"SELECT COUNT(*) c
FROM orders
WHERE status='placed'"
)->fetch();
?>

<!DOCTYPE html>
<html>
<head>

<title>
Admin Dashboard
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h1 class="mb-4">

Dashboard

</h1>

<div class="row">

<div class="col-md-3">

<div class="card-ui">

<h4>

<?=$orders['c']?>

</h4>

<p>
Orders
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-ui">

<h4>

<?=inr(
$revenue['t'] ?? 0
)?>

</h4>

<p>
Revenue
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-ui">

<h4>

<?=$restaurants['c']?>

</h4>

<p>
Restaurants
</p>

</div>

</div>

<div class="col-md-3">

<div class="card-ui">

<h4>

<?=$pending['c']?>

</h4>

<p>
Pending
</p>

</div>

</div>

</div>

</div>

</body>
</html>