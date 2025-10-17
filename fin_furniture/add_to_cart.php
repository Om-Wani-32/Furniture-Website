<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize the cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Get product details from POST data
    $product = array(
        'id' => $_POST['product_id'],
        'name' => $_POST['product_name'],
        'price' => $_POST['product_price'],
        'quantity' => 1
    );

    // Check if product already exists in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] === $product['id']) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }

    // If product not found, add it to cart
    if (!$found) {
        array_push($_SESSION['cart'], $product);
    }

    // Redirect back with success message
    header("Location: index.php?success=true");
    exit();
}
?>

