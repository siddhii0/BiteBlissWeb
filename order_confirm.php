<?php
require 'config/db.php';
?>

<!DOCTYPE html>

<html>

<head>

<title>
Success
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5 text-center">

<div class="card-ui">

<h1>

🎉 Order Placed

</h1>

<p>

Order ID:

#<?=h($_GET['id'])?>

</p>

<p>

Estimated delivery:
25–35 mins

</p>

<a
href="my_orders.php"
class="btn btn-brand">

Track Orders

</a>

</div>

</div>

</body>
</html>