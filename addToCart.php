<?php
session_start();

// Function to add product to cart
function addToCart($id, $name, $price, $image, $quantity) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Check if product already exists in cart, update quantity if it does
    foreach ($_SESSION['cart'] as &$product) {
        if ($product['id'] === $id) {
            $product['quantity'] += $quantity;
            return;
        }
    }

    // Add new product to cart
    $newProduct = array(
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'quantity' => $quantity
    );

    $_SESSION['cart'][] = $newProduct;
}

// Add product to cart from form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'];
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];
    $productImage = $_POST['product_image'];
    $productQuantity = $_POST['product_quantity'];

    addToCart($productId, $productName, $productPrice, $productImage, $productQuantity);
    
    // Redirect back to product page 
    header('Location: ProductPage.php');
    exit();
}
?>
