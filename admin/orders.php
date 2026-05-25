<?php
include 'includes/admin_navbar.php';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$id=(int)$_POST['id'];

$status=$_POST['status'];

$allowed=[
'placed',
'confirmed',
'preparing',
'out_for_delivery',
'delivered',
'cancelled'
];

if(in_array($status,$allowed)){

$stmt=$pdo->prepare(
"UPDATE orders
SET status=:s
WHERE o_id=:id"
);

$stmt->execute([

':s'=>$status,
':id'=>$id

]);

}

}

$stmt=$pdo->query(
"SELECT o.*,u.full_name
FROM orders o
JOIN users u
ON o.u_id=u.u_id
ORDER BY o_id DESC"
);

$orders=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<h2 class="mb-4">
Orders
</h2>

<div class="table-responsive">

<table class="table">

<tr>

<th>ID</th>
<th>User</th>
<th>Total</th>
<th>Status</th>
<th>Update</th>

</tr>

<?php foreach($orders as $o):?>

<tr>

<td>
#<?=$o['o_id']?>
</td>

<td>
<?=h($o['full_name'])?>
</td>

<td>
<?=inr($o['total_amount'])?>
</td>

<td>
<?=h($o['status'])?>
</td>

<td>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<input
type="hidden"
name="id"
value="<?=$o['o_id']?>">

<select
name="status"
class="form-select">

<?php
$list=[
'placed',
'confirmed',
'preparing',
'out_for_delivery',
'delivered',
'cancelled'
];

foreach($list as $s):
?>

<option
value="<?=$s?>"
<?=$o['status']==$s?'selected':''?>>

<?=$s?>

</option>

<?php endforeach;?>

</select>

<button
class="btn btn-brand btn-sm mt-2">

Save

</button>

</form>

</td>

</tr>

<?php endforeach;?>

</table>

</div>

</div>

</body>
</html>