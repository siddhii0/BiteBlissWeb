<?php
require 'config/db.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5">

<h1 class="mb-4">

Your Cart

</h1>

<?php if(!empty($_SESSION['cart'])): ?>

<?php foreach($_SESSION['cart'] as $id=>$item):?>

<div class="card-ui mb-3">

<div class="row align-items-center">

<div class="col-md-4">

<h5>

<?=h($item['title'])?>

</h5>

<p>

<?=inr($item['price'])?>

</p>

</div>

<div class="col-md-4">

<div class="d-flex gap-2">

<button
class="btn btn-outline-dark qty"
data-id="<?=$id?>"
data-type="minus">

−

</button>

<span>

<?=$item['quantity']?>

</span>

<button
class="btn btn-outline-dark qty"
data-id="<?=$id?>"
data-type="plus">

+

</button>

</div>

</div>

<div class="col-md-2">

<strong>

<?=inr(
$item['price']
*
$item['quantity']
)?>

</strong>

</div>

<div class="col-md-2 text-end">

<button
class="btn btn-danger remove"
data-id="<?=$id?>">

X

</button>

</div>

</div>

</div>

<?php endforeach;?>

<div class="card-ui">

<h4>

Subtotal:
<?=inr(cartTotal())?>

</h4>

<a
href="checkout.php"
class="btn btn-brand">

Checkout

</a>

</div>

<?php else:?>

<div class="text-center">

<h3>
Cart Empty
</h3>

<a
href="restaurants.php"
class="btn btn-brand">

Browse Food

</a>

</div>

<?php endif;?>

</div>

<script>

document
.querySelectorAll('.qty')
.forEach(btn=>{

btn.onclick=()=>{

fetch(
'product-action.php',
{

method:'POST',

headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},

body:
'update_qty=1&d_id='
+
btn.dataset.id+
'&type='+
btn.dataset.type

}

)
.then(r=>r.json())
.then(()=>{
location.reload()
});

};

});



document
.querySelectorAll('.remove')
.forEach(btn=>{

btn.onclick=()=>{

fetch(
'product-action.php',
{

method:'POST',

headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},

body:
'remove_item=1&d_id='
+
btn.dataset.id

}

)

.then(r=>r.json())

.then(()=>{
location.reload()
});

};

});

</script>

</body>
</html>