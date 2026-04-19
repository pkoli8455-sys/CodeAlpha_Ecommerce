<?php
include 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check cart
if (empty($_SESSION['cart'])) {
    echo "<div class='alert alert-warning'>Cart is empty!</div>";
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

try {
    // Start transaction (VERY IMPORTANT)
    $conn->begin_transaction();

    $total = 0;
    $products = [];

    // ✅ Fetch all products in ONE query (optimized)
    $ids = implode(",", array_map('intval', $cart));
    $result = $conn->query("SELECT id, name, price FROM products WHERE id IN ($ids)");

    while ($row = $result->fetch_assoc()) {
        $products[$row['id']] = $row;
    }

    // Calculate total
    foreach ($cart as $id) {
        if (isset($products[$id])) {
            $total += $products[$id]['price'];
        }
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();

    $order_id = $stmt->insert_id;

    // Insert order items
    $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, price) VALUES (?, ?, ?)");

    foreach ($cart as $id) {
        if (isset($products[$id])) {
            $price = $products[$id]['price'];
            $stmtItem->bind_param("iid", $order_id, $id, $price);
            $stmtItem->execute();
        }
    }

    // Commit transaction
    $conn->commit();

    // Clear cart
    unset($_SESSION['cart']);

} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    die("Order Failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5 text-center">

    <div class="card shadow p-5">
        <h2 class="text-success">🎉 Order Placed Successfully!</h2>
        <p class="mt-3">Your Order ID is: <strong>#<?php echo $order_id; ?></strong></p>

        <a href="products.php" class="btn btn-primary mt-3">Continue Shopping</a>
        <a href="orders.php" class="btn btn-dark mt-3">View Orders</a>
    </div>

</div>

</body>
</html>