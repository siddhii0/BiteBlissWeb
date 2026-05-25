<?php
require 'config/db.php';

$stmt=$pdo->prepare(
"SELECT d.*,restaurant.title AS restaurant_name
FROM dishes d
JOIN restaurant
ON d.rs_id=restaurant.rs_id
WHERE d.is_available=1
LIMIT 6"
);

$stmt->execute();
$dishes=$stmt->fetchAll();


$stmt=$pdo->prepare(
"SELECT *
FROM restaurant
ORDER BY rs_id DESC
LIMIT 6"
);

$stmt->execute();

$restaurants=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>BiteBliss</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>


<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1 class="display-3 mb-4">

Hungry?<br>
Discover amazing food near you 🍽️

</h1>

<p class="mb-4">

Order from your favorite restaurants with lightning-fast delivery.

</p>

<form
action="restaurants.php"
method="GET">

<input
type="text"
name="search"
class="search-pill"
placeholder="Search restaurants...">

</form>

</div>


<div class="col-lg-6 text-center mt-5 mt-lg-0">

<img
src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200"
class="img-fluid rounded-5 shadow">

</div>

</div>

</div>

</section>



<section class="py-5">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Popular Dishes
</h2>

<a
href="restaurants.php"
class="btn btn-brand">

Explore All

</a>

</div>


<div class="row">

<?php if($dishes):?>

<?php foreach($dishes as $dish):?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card-ui">

<div class="mb-3">

<span class="badge-open">

<?=h($dish['restaurant_name'])?>

</span>

</div>

<h5>

<?=h($dish['title'])?>

</h5>

<p class="text-muted">

<?=inr($dish['price'])?>

</p>

<button
class="btn btn-brand add-cart"
data-id="<?=$dish['d_id']?>">

+ Add To Cart

</button>

</div>

</div>

<?php endforeach;?>

<?php else:?>

<div class="text-center py-5">

<h4>
No dishes available
</h4>

</div>

<?php endif;?>

</div>

</div>

</section>




<section class="py-5">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Featured Restaurants
</h2>

<a
href="restaurants.php"
class="btn btn-brand">

View All

</a>

</div>


<div class="row">

<?php if($restaurants):?>

<?php foreach($restaurants as $r):?>

<div class="col-lg-6 mb-4">

<div class="card-ui">

<h4>

<?=h($r['title'])?>

</h4>

<p>

<?=h($r['address'])?>

</p>

<div class="d-flex justify-content-between">

<span>

⭐ <?=h($r['avg_rating'])?>

</span>

<span>

🕒 <?=h($r['delivery_time'])?>

</span>

</div>

<div class="mt-3">

<?php if($r['is_open']==1):?>

<span class="badge-open">

Open

</span>

<?php else:?>

<span class="badge bg-danger">

Closed

</span>

<?php endif;?>

</div>

<a
href="menu.php?rs_id=<?=$r['rs_id']?>"
class="btn btn-brand mt-3">

View Menu

</a>

</div>

</div>

<?php endforeach;?>

<?php else:?>

<div class="text-center py-5">

<h4>
No restaurants available
</h4>

</div>

<?php endif;?>

</div>

</div>

</section>



<section class="py-5">

<div class="container">

<h2 class="mb-4 text-center">

How It Works

</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card-ui text-center">

<h3>🍽️</h3>

<h5>Select Food</h5>

<p>
Browse nearby restaurants and menus
</p>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-ui text-center">

<h3>🛒</h3>

<h5>Add To Cart</h5>

<p>
Choose dishes and place order
</p>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-ui text-center">

<h3>🚴</h3>

<h5>Fast Delivery</h5>

<p>
Track your order to your doorstep
</p>

</div>

</div>

</div>

</div>

</section>


<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php';?>

</body>
</html>