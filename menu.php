<?php

require 'config/db.php';

$id=(int)$_GET['rs_id'];

$stmt=$pdo->prepare(
"SELECT *
FROM restaurant
WHERE rs_id=:id"
);

$stmt->execute([
':id'=>$id
]);

$res=$stmt->fetch();

if(!$res){

die("Restaurant not found");

}

$stmt=$pdo->prepare(
"SELECT *
FROM dishes
WHERE rs_id=:id"
);

$stmt->execute([
':id'=>$id
]);

$dishes=$stmt->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>

<title>

<?=h($res['title'])?>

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

<div class="container py-5">

<div class="card-ui mb-4">

<h1>

<?=h($res['title'])?>

</h1>

<p>

<?=h($res['address'])?>

</p>

<span>

⭐ <?=$res['avg_rating']?>

</span>

</div>


<div class="row">

<?php foreach($dishes as $d):?>

<div class="col-md-4 mb-4">

<div class="card-ui">

<div>

<?=$d['is_veg']
?
'🟢 Veg'
:
'🔴 Non Veg'
?>

</div>

<h5>

<?=h($d['title'])?>

</h5>

<p>

<?=h($d['description'])?>

</p>

<h6>

<?=inr($d['price'])?>

</h6>

<button
class="btn btn-brand add-cart"
data-id="<?=$d['d_id']?>">

+ Add

</button>

</div>

</div>

<?php endforeach;?>

</div>

</div>

<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php';?>

</body>
</html>