<?php
require 'config/db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['cart'])){
    $_SESSION['cart']=[];
}

/* ADD TO CART */
if(isset($_POST['add_to_cart'])){

    $d_id=(int)$_POST['d_id'];

    $stmt=$pdo->prepare(
    "SELECT * FROM dishes
    WHERE d_id=:id"
    );

    $stmt->execute([
    ':id'=>$d_id
    ]);

    $dish=$stmt->fetch();

    if(!$dish){

        echo json_encode([
        'success'=>false
        ]);

        exit;
    }

    if(isset($_SESSION['cart'][$d_id])){

        $_SESSION['cart'][$d_id]['quantity']++;

    }else{

        $_SESSION['cart'][$d_id]=[

        'title'=>$dish['title'],
        'price'=>$dish['price'],
        'quantity'=>1,
        'rs_id'=>$dish['rs_id'],
        'img'=>$dish['img']

        ];
    }

    echo json_encode([

    'success'=>true,
    'count'=>cartCount(),
    'total'=>cartTotal()

    ]);

    exit;
}


/* UPDATE QUANTITY */

if(isset($_POST['update_qty'])){

    $id=(int)$_POST['d_id'];

    $type=$_POST['type'];

    if(isset($_SESSION['cart'][$id])){

        if($type=="plus"){

            $_SESSION['cart'][$id]['quantity']++;

        }

        if(
        $type=="minus"
        &&
        $_SESSION['cart'][$id]['quantity']>1
        ){

            $_SESSION['cart'][$id]['quantity']--;

        }

    }

    echo json_encode([

    'success'=>true,
    'count'=>cartCount(),
    'total'=>cartTotal()

    ]);

    exit;
}


/* REMOVE */

if(isset($_POST['remove_item'])){

$id=(int)$_POST['d_id'];

unset(
$_SESSION['cart'][$id]
);

echo json_encode([

'success'=>true,
'count'=>cartCount()

]);

exit;

}

echo json_encode([
'success'=>false
]);