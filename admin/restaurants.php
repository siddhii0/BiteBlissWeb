<?php
include 'includes/admin_navbar.php';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$title=trim($_POST['title']);
$address=trim($_POST['address']);
$delivery=trim($_POST['delivery_time']);
$min=(int)$_POST['min_order'];
$rating=(float)$_POST['rating'];

$stmt=$pdo->prepare(
"INSERT INTO restaurant
(title,address,delivery_time,min_order,avg_rating)
VALUES
(:t,:a,:d,:m,:r)"
);

$stmt->execute([

':t'=>$title,
':a'=>$address,
':d'=>$delivery,
':m'=>$min,
':r'=>$rating

]);

}

$data=$pdo->query(
"SELECT * FROM restaurant
ORDER BY rs_id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<title>Restaurants</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h2 class="mb-4">
Restaurant Management
</h2>

<div class="card-ui mb-5">

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<div class="row">

<div class="col-md-4">

<input
name="title"
class="form-control mb-3"
placeholder="Restaurant Name"
required>

</div>

<div class="col-md-4">

<input
name="address"
class="form-control mb-3"
placeholder="Address">

</div>

<div class="col-md-2">

<input
name="delivery_time"
class="form-control mb-3"
placeholder="30 mins">

</div>

<div class="col-md-1">

<input
name="min_order"
type="number"
class="form-control mb-3"
placeholder="299">

</div>

<div class="col-md-1">

<input
name="rating"
step=".1"
class="form-control mb-3"
placeholder="4.5">

</div>

</div>

<button class="btn btn-brand">
Add Restaurant
</button>

</form>

</div>

<div class="table-responsive">

<table class="table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Rating</th>
<th>Delivery</th>
</tr>

<?php foreach($data as $r):?>

<tr>

<td><?=$r['rs_id']?></td>

<td><?=h($r['title'])?></td>

<td>⭐ <?=$r['avg_rating']?></td>

<td><?=$r['delivery_time']?></td>

</tr>

<?php endforeach;?>

</table>

</div>

</div>

</body>
</html>