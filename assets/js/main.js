document.querySelectorAll('.add-cart')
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
'add_to_cart=1&d_id='
+
btn.dataset.id

}

)

.then(r=>r.json())

.then(data=>{

if(data.success){

document.getElementById(
'cartCount'
).innerText=
data.count;

showToast(
'Added to cart'
);

}

});

};

});


function showToast(msg){

let t=
document.createElement(
'div'
);

t.className='toast-ui';

t.innerText=msg;

document.body.appendChild(t);

setTimeout(
()=>{
t.remove()
},
3000
);

}