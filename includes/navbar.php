<nav class="navbar navbar-expand-lg">

<div class="container">

<a
class="navbar-brand"
href="index.php">

BiteBliss

</a>


<div class="ms-auto d-flex gap-3 align-items-center">

<a href="restaurants.php">
Restaurants
</a>


<a href="cart.php">

Cart

<span
class="badge bg-danger"
id="cartCount">

<?=cartCount()?>

</span>

</a>


<?php if(isset($_SESSION['user_id'])): ?>

<a href="profile.php">
Profile
</a>

<a href="my_orders.php">
Orders
</a>

<a href="logout.php">
Logout
</a>


<?php else: ?>

<a href="login.php">
Login
</a>

<a href="register.php">
Register
</a>

<?php endif; ?>


</div>

</div>

</nav>