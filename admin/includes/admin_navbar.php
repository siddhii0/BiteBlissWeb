<?php
require_once '../config/db.php';

if(!isset($_SESSION['admin_id'])){
header("Location:login.php");
exit;
}
?>

<nav class="navbar navbar-dark bg-dark p-3">

<div class="container">

<a class="navbar-brand" href="index.php">

BiteBliss Admin

</a>

<div>

<a
class="btn btn-outline-light me-2"
href="restaurants.php">

Restaurants

</a>

<a
class="btn btn-outline-light me-2"
href="dishes.php">

Dishes

</a>

<a
class="btn btn-outline-light me-2"
href="orders.php">

Orders

</a>

<a
class="btn btn-danger"
href="../logout.php">

Logout

</a>

</div>

</div>

</nav>