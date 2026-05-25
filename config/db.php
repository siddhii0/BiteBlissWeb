<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

ini_set('session.cookie_httponly',1);
ini_set('session.use_strict_mode',1);

session_start();

define('DB_HOST','127.0.0.1');
define('DB_PORT','3307');
define('DB_NAME','bitebliss');
define('DB_USER','root');
define('DB_PASS','');

try{

$pdo=new PDO(
"mysql:host=".DB_HOST.";
port=".DB_PORT.";
dbname=".DB_NAME.";
charset=utf8mb4",

DB_USER,
DB_PASS

);

$pdo->setAttribute(
PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION
);

$pdo->setAttribute(
PDO::ATTR_DEFAULT_FETCH_MODE,
PDO::FETCH_ASSOC
);

}catch(PDOException $e){

die("Database connection failed");

}


if(empty($_SESSION['csrf_token'])){

$_SESSION['csrf_token']=bin2hex(
random_bytes(32)
);

}


function verifyCsrf(){

if(
!isset($_POST['csrf_token']) ||
!hash_equals(
$_SESSION['csrf_token'],
$_POST['csrf_token']
)
){

die("CSRF validation failed");

}

}


function h($str){

return htmlspecialchars(
$str ?? '',
ENT_QUOTES,
'UTF-8'
);

}


function inr($amount){

return "₹".number_format(
$amount,
0
);

}


function cartCount(){

if(empty($_SESSION['cart'])){

return 0;

}

$total=0;

foreach($_SESSION['cart'] as $item){

$total+=$item['quantity'];

}

return $total;

}


function cartTotal(){

if(empty($_SESSION['cart'])){

return 0;

}

$total=0;

foreach($_SESSION['cart'] as $item){

$total+=
$item['price']
*
$item['quantity'];

}

return $total;

}


function deliveryCharge(){

return cartTotal()>=299 ? 0 : 40;

}


function grandTotal(){

$subtotal=cartTotal();

$tax=($subtotal*5)/100;

return
$subtotal+
$tax+
deliveryCharge();

}
?>