<?php
include 'config.php';

// Number of products to show
$limit = 12;

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT $limit");
?>

<!DOCTYPE html>
<html>
<head>
    <title>MyStore - Home</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .product-img {
            height: 200px;
            object-fit: cover;
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: white;
            padding: 60px 20px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<!-- 🔝 NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- 🎯 HERO -->
<div class="container mt-4">
    <div class="hero text-center shadow">
        <h1 class="display-5 fw-bold">Welcome to MyStore 🛍️</h1>
        <p class="lead">Shop the latest products at unbeatable prices</p>
        <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
    </div>
</div>

<!-- 🛍️ PRODUCTS -->
<div class="container mt-5">
    <h3 class="mb-4 fw-bold">Featured Products</h3>

    <div class="row">

        <?php while($row = $result->fetch_assoc()) { 

            // Image fallback
            $image = !empty($row['image']) ? $row['image'] : 'default.jpg';
        ?>

            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card shadow-sm">

                    <!-- 🖼️ PRODUCT IMAGE -->
                    <img src="images/<?php echo $image; ?>" class="card-img-top product-img" alt="Product">

                    <div class="card-body text-center">
                        <h5 class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></h5>
                        <p class="text-success fw-bold mb-3">₹<?php echo number_format($row['price'], 2); ?></p>

                        <a href="products.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">
                            Add to Cart
                        </a>
                    </div>

                </div>
            </div>

        <?php } ?>

    </div>

    <!-- 🔽 VIEW ALL BUTTON -->
    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-dark btn-lg">
            View All Products →
        </a>
    </div>

</div>

<!-- 🔻 FOOTER -->
<footer class="bg-dark text-white text-center p-4 mt-5">
    <p class="mb-0">© <?php echo date("Y"); ?> MyStore | All Rights Reserved</p>
</footer>

</body>
</html>