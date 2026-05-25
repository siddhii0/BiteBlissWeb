<?php

require 'config/db.php';

if(!isset($_SESSION['otp_phone'])){

header("Location:login.php");
exit;

}

$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$otp=trim($_POST['otp']);

$stmt=$pdo->prepare(
"SELECT *
FROM users
WHERE
phone=:phone
AND otp_code=:otp"
);

$stmt->execute([

':phone'=>$_SESSION['otp_phone'],
':otp'=>$otp

]);

$user=$stmt->fetch();

if($user){

session_regenerate_id(true);

$_SESSION['user_id']=$user['u_id'];

$stmt=$pdo->prepare(
"UPDATE users
SET
otp_code=NULL,
otp_expiry=NULL
WHERE u_id=:id"
);

$stmt->execute([
':id'=>$user['u_id']
]);

unset($_SESSION['otp_phone']);

header("Location:index.php");
exit;

}else{

$error="Invalid OTP";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Verify OTP</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card-ui">

<h2 class="mb-4">
Verify OTP
</h2>

<?php if($error):?>

<div class="alert alert-danger">

<?=h($error)?>

</div>

<?php endif;?>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<input
name="otp"
class="form-control mb-3"
placeholder="Enter OTP"
required>

<button
class="btn btn-brand w-100">

Verify

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>