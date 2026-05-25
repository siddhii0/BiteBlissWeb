<?php

require 'config/db.php';
require 'includes/auth_check.php';


if(empty($_SESSION['cart'])){

header("Location:cart.php");
exit;

}


$stmt=$pdo->prepare(
"SELECT *
FROM users
WHERE u_id=:id"
);

$stmt->execute([
':id'=>$_SESSION['user_id']
]);

$user=$stmt->fetch();


if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$address=trim($_POST['address']);

$payment=$_POST['payment'];

$stmt=$pdo->prepare(
"INSERT INTO orders
(
u_id,
total_amount,
delivery_address,
payment_method
)

VALUES
(
:u,
:t,
:a,
:p
)"
);

$stmt->execute([

':u'=>$_SESSION['user_id'],
':t'=>grandTotal(),
':a'=>$address,
':p'=>$payment

]);

$orderID=
$pdo->lastInsertId();


foreach(
$_SESSION['cart']
as
$id=>$item
){

$stmt=$pdo->prepare(
"INSERT INTO order_items
(
o_id,
d_id,
title,
quantity,
price
)

VALUES
(
:o,
:d,
:t,
:q,
:p
)"
);

$stmt->execute([

':o'=>$orderID,
':d'=>$id,
':t'=>$item['title'],
':q'=>$item['quantity'],
':p'=>$item['price']

]);

}

unset($_SESSION['cart']);

header(
"Location:order_confirm.php?id=".$orderID
);

exit;

}

?>

<!DOCTYPE html>

<html>

<head>

<title>
Checkout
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

<div class="row">

<div class="col-md-8">

<div class="card-ui">

<h3>
Delivery Details
</h3>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<label>
Delivery Address
</label>

<textarea
name="address"
class="form-control mb-4"
required><?=h($user['address'])?></textarea>


<label>
Payment Method
</label>

<select
name="payment"
id="paymentMethod"
class="form-select mb-4">

<option value="cod">
Cash on Delivery
</option>

<option value="upi">
UPI
</option>

<option value="card">
Card
</option>

</select>


<div
id="upiBox"
style="display:none;">

<input
class="form-control mb-3"
placeholder="UPI ID">

</div>


<div
id="cardBox"
style="display:none;">

<input
class="form-control mb-3"
placeholder="Card Number">

<input
class="form-control mb-3"
placeholder="MM/YY">

<input
class="form-control"
placeholder="CVV">

</div>

<button
class="btn btn-brand">

Place Order

</button>

</form>

</div>

</div>


<div class="col-md-4">

<div class="card-ui">

<h4>

Order Summary

</h4>

<hr>

<p>

Subtotal:

<?=inr(cartTotal())?>

</p>

<p>

Delivery:

<?=deliveryCharge()==0
?
"<span style='color:green'>FREE</span>"
:
inr(deliveryCharge())
?>

</p>

<p>

Tax:

<?=inr(
(cartTotal()*5)/100
)?>

</p>

<hr>

<h4>

<?=inr(grandTotal())?>

</h4>

</div>

</div>

</div>

</div>


<script>

let pay=
document.getElementById(
'paymentMethod'
);

pay.onchange=()=>{

document
.getElementById(
'upiBox'
)
.style.display='none';

document
.getElementById(
'cardBox'
)
.style.display='none';


if(pay.value=="upi"){

document
.getElementById(
'upiBox'
)
.style.display='block';

}


if(pay.value=="card"){

document
.getElementById(
'cardBox'
)
.style.display='block';

}

};

</script>

</body>
</html>