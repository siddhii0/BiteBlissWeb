<?php

require 'config/db.php';

$error='';
$success='';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$phone=trim($_POST['phone']);

if(!preg_match('/^[6-9][0-9]{9}$/',$phone)){
$error="Enter valid mobile number";
}else{

$stmt=$pdo->prepare(
"SELECT *
FROM users
WHERE phone=:phone"
);

$stmt->execute([
':phone'=>$phone
]);

$user=$stmt->fetch();

if(!$user){

$error="Mobile number not registered";

}else{

$otp=strval(rand(100000,999999));

$expiry=date(
'Y-m-d H:i:s',
time()+600
);

$stmt=$pdo->prepare(
"UPDATE users
SET
otp_code=:otp,
otp_expiry=:exp
WHERE phone=:phone"
);

$stmt->execute([

':otp'=>$otp,
':exp'=>$expiry,
':phone'=>$phone

]);

$_SESSION['otp_phone']=$phone;

/* DEV mode only */
$success="DEV OTP: ".$otp;

}

}

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width,initial-scale=1">

<title>Login</title>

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

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card-ui">

<h2 class="mb-4 text-center">

Login with OTP

</h2>


<?php if($error):?>

<div class="alert alert-danger">

<?=h($error)?>

</div>

<?php endif;?>


<?php if($success):?>

<div class="alert alert-success">

<?=h($success)?>

<br><br>

<a
href="verify-otp.php"
class="btn btn-brand">

Verify OTP

</a>

</div>

<?php endif;?>


<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">


<div class="mb-3">

<label>

Mobile Number

</label>

<input
type="text"
name="phone"
maxlength="10"
class="form-control"
placeholder="Enter mobile number"
required>

</div>


<button
class="btn btn-brand w-100">

Send OTP

</button>

</form>


<p class="mt-4 text-center">

New user?

<a href="register.php">

Create Account

</a>

</p>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php';?>

</body>
</html>