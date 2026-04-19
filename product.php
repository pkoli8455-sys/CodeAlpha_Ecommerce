<?php
include 'config.php';

// Check product ID
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch product safely
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found";
    exit();
}

// Image fallback
$image = !empty($product['image']) ? $product['image'] : 'default.jpg';
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($product['name']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
}

.product-img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    border-radius: 12px;
}

.thumb {
    width: 70px;
    height: 70px;
    object-fit: cover;
    margin: 5px;
    border-radius: 6px;
    cursor: pointer;
    border: 2px solid #ddd;
}

.thumb:hover {
    border-color: #0d6efd;
}

.price {
    font-size: 30px;
    font-weight: bold;
    color: #28a745;
}

.old-price {
    text-decoration: line-through;
    color: #888;
    margin-left: 10px;
}

.badge-off {
    background: #ff5722;
    color: #fff;
    padding: 4px 10px;
    border-radius: 5px;
    font-size: 14px;
}

.btn-lg {
    padding: 12px;
    font-size: 18px;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">

    <div class="row g-5">

        <!-- 🖼️ IMAGE -->
        <div class="col-md-6">

            <img src="images/<?php echo $image; ?>" id="mainImage" class="product-img shadow">

            <div class="mt-3">
                <img src="images/<?php echo $image; ?>" class="thumb" onclick="changeImage(this)">
                <img src="images/<?php echo $image; ?>" class="thumb" onclick="changeImage(this)">
                <img src="images/<?php echo $image; ?>" class="thumb" onclick="changeImage(this)">
            </div>

        </div>

        <!-- 📄 DETAILS -->
        <div class="col-md-6">

            <h2 class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></h2>

            <!-- ⭐ Rating -->
            <div class="mb-2">
                ⭐⭐⭐⭐☆ <span class="text-muted">(120 reviews)</span>
            </div>

            <!-- 💰 Price -->
            <div class="price">
                ₹<?php echo number_format($product['price'], 2); ?>
                <span class="old-price">₹<?php echo number_format($product['price'] + 500, 2); ?></span>
            </div>

            <span class="badge-off">20% OFF</span>

            <hr>

            <!-- 📦 Details -->
            <p><strong>Color:</strong> <?php echo htmlspecialchars($product['color'] ?? 'Black'); ?></p>
            <p><strong>Material:</strong> <?php echo htmlspecialchars($product['material'] ?? 'Premium'); ?></p>
            <p><strong>Warranty:</strong> <?php echo htmlspecialchars($product['warranty'] ?? '1 Year'); ?></p>

            <hr>

            <!-- 🛒 ACTION BUTTONS -->
            <a href="products.php?id=<?php echo $product['id']; ?>" 
               class="btn btn-primary btn-lg w-100 mb-2">
               Add to Cart
            </a>

            <a href="buy_now.php?id=<?php echo $product['id']; ?>" 
               class="btn btn-success btn-lg w-100">
               Buy Now
            </a>

        </div>

    </div>

    <!-- 📄 DESCRIPTION -->
    <div class="mt-5">
        <h4>Product Description</h4>
        <p class="text-muted">
            This product is crafted with high-quality materials ensuring durability, comfort, 
            and long-lasting performance. Ideal for daily use and modern lifestyle needs.
        </p>
    </div>

</div>

<script>
function changeImage(element) {
    document.getElementById("mainImage").src = element.src;
}
</script>

</body>
</html>