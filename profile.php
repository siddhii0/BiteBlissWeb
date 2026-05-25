<?php

require 'config/db.php';
require 'includes/auth_check.php';

$msg='';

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

$name=trim($_POST['full_name']);
$phone=trim($_POST['phone']);
$address=trim($_POST['address']);
$type=$_POST['address_type'];

$image=$user['profile_image'];

if(isset($_FILES['profile']) && $_FILES['profile']['error']==0){

$allowed=[
'image/jpeg',
'image/png',
'image/webp'
];

if(
in_array(
$_FILES['profile']['type'],
$allowed
)
&&
$_FILES['profile']['size']<2097152
){

$ext=
pathinfo(
$_FILES['profile']['name'],
PATHINFO_EXTENSION
);

$file=
time().".".$ext;

move_uploaded_file(
$_FILES['profile']['tmp_name'],
"assets/images/uploads/".$file
);

$image=$file;

}

}

$stmt=$pdo->prepare(
"UPDATE users
SET
full_name=:n,
phone=:p,
address=:a,
address_type=:t,
profile_image=:img
WHERE u_id=:id"
);

$stmt->execute([

':n'=>$name,
':p'=>$phone,
':a'=>$address,
':t'=>$type,
':img'=>$image,
':id'=>$_SESSION['user_id']

]);

$msg="Profile Updated";


$stmt=$pdo->prepare(
"SELECT *
FROM users
WHERE u_id=:id"
);

$stmt->execute([
':id'=>$_SESSION['user_id']
]);

$user=$stmt->fetch();

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php';?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card-ui">

<h2 class="mb-4">

My Profile

</h2>

<?php if($msg):?>

<div class="alert alert-success">

<?=h($msg)?>

</div>

<?php endif;?>


<form
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="csrf_token"
value="<?=h($_SESSION['csrf_token'])?>">


<div class="text-center mb-4">

<?php if(!empty($user['profile_image'])):?>

<img
src="assets/images/uploads/<?=h($user['profile_image'])?>"
style="
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;">

<?php endif;?>

<input
type="file"
name="profile"
class="form-control mt-3">

</div>


<label>Name</label>

<input
name="full_name"
class="form-control mb-3"
value="<?=h($user['full_name'])?>">


<label>Email</label>

<input
class="form-control mb-3"
value="<?=h($user['email'])?>"
disabled>


<label>Phone</label>

<input
name="phone"
class="form-control mb-3"
value="<?=h($user['phone'])?>">


<label>Address Label</label>

<select
name="address_type"
class="form-select mb-3">

<option
<?=($user['address_type']=="Home")?'selected':''?>>

Home

</option>

<option
<?=($user['address_type']=="Work")?'selected':''?>>

Work

</option>

<option
<?=($user['address_type']=="Other")?'selected':''?>>

Other

</option>

</select>


<label>Delivery Address</label>

<textarea
id="address"
name="address"
class="form-control mb-3"
rows="4"><?=h($user['address'])?></textarea>


<button
type="button"
onclick="getLocation()"
class="btn btn-outline-dark mb-3">

Use Current Location

</button>


<div
id="map"
style="
height:250px;
border-radius:15px;
margin-bottom:20px;
">

</div>


<button
class="btn btn-brand">

Save Changes

</button>

</form>

</div>

</div>

</div>

</div>



<script
src="https://maps.googleapis.com/maps/api/js?key=your_api_key&libraries=places">
</script>

<script>

let input=
document.getElementById(
'address'
);

let autoComplete=
new google.maps.places.Autocomplete(
input
);

let map=
new google.maps.Map(
document.getElementById('map'),
{
zoom:13,
center:{
lat:19.0760,
lng:72.8777
}
}
);

let marker=
new google.maps.Marker({
map:map
});


autoComplete.addListener(
'place_changed',
()=>{

let place=
autoComplete.getPlace();

if(
!place.geometry
)return;

map.setCenter(
place.geometry.location
);

marker.setPosition(
place.geometry.location
);

}
);


function getLocation(){

navigator.geolocation.getCurrentPosition(

(pos)=>{

let lat=pos.coords.latitude;

let lng=pos.coords.longitude;

let loc={
lat:lat,
lng:lng
};

map.setCenter(loc);

marker.setPosition(loc);

},

()=>{

alert(
'Location permission denied'
);

}

);

}

</script>

<?php include 'includes/footer.php';?>

</body>
</html>