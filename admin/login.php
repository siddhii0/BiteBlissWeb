<?php
require '../config/db.php';

$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){

verifyCsrf();

$username=trim($_POST['username']);
$password=$_POST['password'];

$stmt=$pdo->prepare(
"SELECT * FROM admins WHERE username=:u"
);

$stmt->execute([
':u'=>$username
]);

$admin=$stmt->fetch();

if($admin){

if(password_verify(
$password,
$admin['password']
)){

session_regenerate_id(true);

$_SESSION['admin_id']=$admin['a_id'];

header("Location:index.php");
exit;

}

}

$error='Invalid login';

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card-ui">

<h2 class="mb-4">
Admin Login
</h2>

<?php if($error): ?>

<div class="alert alert-danger">

<?=h($error)?>

</div>

<?php endif; ?>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">

<div class="mb-3">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required>

</div>

<div class="mb-3">

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

</div>

<button
class="btn btn-brand w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>