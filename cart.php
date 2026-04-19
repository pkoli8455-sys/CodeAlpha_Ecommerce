<?php
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// REMOVE ITEM
if (isset($_GET['remove'])) {
    $key = (int) $_GET['remove'];
    unset($_SESSION['cart'][$key]);

    // Re-index array
    $_SESSION['cart'] = array_values($_SESSION['cart']);

    header("Location: cart.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <h2>Your Cart</h2>

    <?php if (!empty($_SESSION['cart'])) { ?>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php
            foreach ($_SESSION['cart'] as $key => $id) {

                $id = (int)$id;
                $result = $conn->query("SELECT * FROM products WHERE id = $id");
                $product = $result->fetch_assoc();

                if ($product) {
                    $total += $product['price'];
            ?>

                <tr>
                    <td><?php echo $product['name']; ?></td>
                    <td>₹<?php echo $product['price']; ?></td>
                    <td>
                        <a href="cart.php?remove=<?php echo $key; ?>" class="btn btn-danger btn-sm">
                            Remove
                        </a>
                    </td>
                </tr>

            <?php } } ?>

            </tbody>
        </table>

        <h4>Total: ₹<?php echo $total; ?></h4>

        <a href="checkout.php" class="btn btn-success">Checkout</a>

    <?php } else { ?>

        <div class="alert alert-warning mt-3">
            Your cart is empty
        </div>

    <?php } ?>
</div>

</body>
</html>