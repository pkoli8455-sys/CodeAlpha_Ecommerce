<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">MyStore</a>

        <div>
            <a href="index.php" class="btn btn-outline-light">Home</a>
            <a href="products.php" class="btn btn-outline-light">Products</a>
            <a href="cart.php" class="btn btn-warning">Cart</a>
            <a href="orders.php" class="btn btn-info">My Orders</a>
            <?php if(isset($_SESSION['user_id'])) { ?>
    <span class="text-white me-2">
        Hi, <?php echo $_SESSION['user_email']; ?>
    </span>
    <a href="logout.php" class="btn btn-danger">Logout</a>
<?php } else { ?>
    <a href="login.php" class="btn btn-success">Login</a>
<?php } ?>
        </div>
    </div>
</nav>