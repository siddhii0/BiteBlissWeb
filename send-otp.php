<?php
require 'config/db.php';

header('Content-Type: application/json');

$phone=trim($_POST['phone'] ?? '');

if(!preg_match('/^[6-9][0-9]{9}$/',$phone)){
echo json_encode([
'success'=>false,
'message'=>'Invalid phone'
]);
exit;
}

$otp=rand(100000,999999);

$expiry=date(
'Y-m-d H:i:s',
strtotime('+10 minutes')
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

/*
Replace below with Twilio/Fast2SMS/MSG91 API
*/

$_SESSION['dev_otp']=$otp;

echo json_encode([
'success'=>true
]);