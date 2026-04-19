<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_GET['id'];

// Clear cart
$_SESSION['cart'] = [];

// Add selected product
$_SESSION['cart'][] = $id;

// Redirect to checkout
header("Location: checkout.php");
exit();