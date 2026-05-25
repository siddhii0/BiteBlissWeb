<?php

include 'includes/admin_navbar.php';

$restaurants=$pdo->query(
"SELECT * FROM restaurant"
)->fetchAll();

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$stmt=$pdo->prepare(
"INSERT INTO dishes
(rs_id,title,description,price,is_veg)
VALUES
(:r,:t,:d,:p,:v)"
);

$stmt->execute([

':r'=>$_POST['rs_id'],
':t'=>$_POST['title'],
':d'=>$_POST['description'],
':p'=>$_POST['price'],
':v'=>$_POST['is_veg']

]);

}

$dishes=$pdo->query(
"SELECT d.*,restaurant.title rname
FROM dishes d
JOIN restaurant
ON d.rs_id=restaurant.rs_id
ORDER BY d_id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Dishes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h2 class="mb-4">
Dish Management
</h2>

<div class="card-ui mb-5">

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<div class="row">

<div class="col-md-3">

<select
name="rs_id"
class="form-select">

<?php foreach($restaurants as $r):?>

<option
value="<?=$r['rs_id']?>">

<?=h($r['title'])?>

</option>

<?php endforeach;?>

</select>

</div>

<div class="col-md-3">

<input
name="title"
class="form-control"
placeholder="Dish Name">

</div>

<div class="col-md-2">

<input
name="price"
class="form-control"
placeholder="Price">

</div>

<div class="col-md-2">

<select
name="is_veg"
class="form-select">

<option value="1">
Veg
</option>

<option value="0">
Non Veg
</option>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-brand">
Add
</button>

</div>

</div>

<textarea
name="description"
class="form-control mt-3"
placeholder="Description"></textarea>

</form>

</div>


<table class="table">

<tr>
<th>Dish</th>
<th>Restaurant</th>
<th>Price</th>
<th>Type</th>
</tr>

<?php foreach($dishes as $d):?>

<tr>

<td>

<?=h($d['title'])?>

</td>

<td>

<?=h($d['rname'])?>

</td>

<td>

<?=inr($d['price'])?>

</td>

<td>

<?=$d['is_veg'] ? '🟢 Veg' : '🔴 Non Veg'?>

</td>

</tr>

<?php endforeach;?>

</table>

</div>

</body>
</html>