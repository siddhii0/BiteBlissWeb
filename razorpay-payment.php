<?php
require 'config/db.php';

$total=grandTotal()*100;
?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<button id="rzp-button" class="btn btn-brand">
Pay Now
</button>

<script>

var options={

key:"YOUR_RAZORPAY_KEY",

amount:<?=$total?>,

currency:"INR",

name:"BiteBliss",

description:"Food Order",

handler:function(response){

fetch(
'payment-success.php',
{
method:'POST',

headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},

body:
'payment_id='+
response.razorpay_payment_id
}
)
.then(()=>{

location=
'order_confirm.php'

})

}

};

new Razorpay(options);

document
.getElementById(
'rzp-button'
)
.onclick=function(e){

rzp1=
new Razorpay(options);

rzp1.open();

e.preventDefault();

}

</script>