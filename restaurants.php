<?php
require 'config/db.php';

$search='';

if(isset($_GET['search'])){
    $search=trim($_GET['search']);
}

if($search!=''){

$stmt=$pdo->prepare(
"SELECT * FROM restaurant
WHERE title LIKE :search"
);

$stmt->execute([
':search'=>'%'.$search.'%'
]);

}else{

$stmt=$pdo->query(
"SELECT * FROM restaurant"
);

}

$restaurants=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1">

<title>Restaurants</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5">

<h2 class="mb-4">
Restaurants
</h2>

<div class="row">

<?php if(count($restaurants)>0):?>

<?php foreach($restaurants as $r):?>

<div class="col-md-6 mb-4">

<div class="card-ui">

<img
src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800"
class="img-fluid rounded mb-3"
style="height:220px;width:100%;object-fit:cover;">

<h4>

<?=h($r['title'])?>

</h4>

<p>

<?=h($r['address'])?>

</p>

<div
class="d-flex justify-content-between">

<span>

⭐ <?=h($r['avg_rating'])?>

</span>

<span>

🕒 <?=h($r['delivery_time'])?>

</span>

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

<div class="text-center p-5">

<h3>
No restaurants found
</h3>

<a
href="index.php"
class="btn btn-brand">

Go Home

</a>

</div>

<?php endif;?>

</div>

</div>

<?php include 'includes/footer.php';?>

</body>
</html>