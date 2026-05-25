<?php
require 'config/db.php';

$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$full_name=trim($_POST['full_name']);
$phone=trim($_POST['phone']);
$email=trim($_POST['email']);

if(!preg_match('/^[6-9][0-9]{9}$/',$phone)){
$error="Enter valid mobile number";
}

if(empty($error)){

$stmt=$pdo->prepare(
"SELECT u_id FROM users
WHERE phone=:phone"
);

$stmt->execute([
':phone'=>$phone
]);

if($stmt->fetch()){
$error="Phone already registered";
}else{

$otp=rand(100000,999999);

$expiry=date(
'Y-m-d H:i:s',
strtotime('+10 minutes')
);

$password=password_hash(
bin2hex(random_bytes(8)),
PASSWORD_BCRYPT
);

$stmt=$pdo->prepare(
"INSERT INTO users
(
full_name,
username,
email,
password,
phone,
otp_code,
otp_expiry
)
VALUES
(
:name,
:user,
:email,
:pass,
:phone,
:otp,
:expiry
)"
);

$stmt->execute([

':name'=>$full_name,

':user'=>$phone,

':email'=>$email,

':pass'=>$password,

':phone'=>$phone,

':otp'=>$otp,

':expiry'=>$expiry

]);

$_SESSION['otp_phone']=$phone;

/*
Real SMS:
MSG91 / Twilio API
*/

echo "
<script>
alert('DEV OTP: $otp');
location='verify-otp.php';
</script>
";

exit;

}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card-ui">

<h2>Create Account</h2>

<?php if($error):?>

<div class="alert alert-danger">
<?=$error?>
</div>

<?php endif;?>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<input
class="form-control mb-3"
name="full_name"
placeholder="Full Name"
required>

<input
class="form-control mb-3"
name="phone"
placeholder="Mobile Number"
maxlength="10"
required>

<input
class="form-control mb-3"
name="email"
placeholder="Email (optional)">

<button class="btn btn-brand w-100">

Continue

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>