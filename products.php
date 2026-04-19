<?php
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ADD TO CART LOGIC
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Prevent duplicate OR increase quantity (simple version: allow duplicates)
    $_SESSION['cart'][] = $id;

    // Redirect to avoid duplicate add on refresh
    header("Location: products.php");
    exit();
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">All Products</h2>

    <div class="row">

    <?php while($row = $result->fetch_assoc()) { ?>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-3">

    <!-- ✅ CLICKABLE IMAGE -->
    <a href="product.php?id=<?php echo $row['id']; ?>">
        <img src="images/<?php echo $row['image']; ?>" 
             class="img-fluid mb-2" 
             style="height:150px; object-fit:cover;">
    </a>

    <h5><?php echo $row['name']; ?></h5>
    <p class="text-success fw-bold">₹<?php echo $row['price']; ?></p>

    <!-- ✅ ADD TO CART stays same -->
    <a href="products.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
        Add to Cart
    </a>

</div>
        </div>

    <?php } ?>

    </div>
</div>

</body>
</html>