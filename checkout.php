<?php
session_start();

$mysql_host = 'localhost';
$mysql_user = 'root';
$mysql_pass = '';
$mysql_db = 'ArtSupplies';

$conn = mysqli_connect($mysql_host, $mysql_user, $mysql_pass, $mysql_db);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['checkout']) && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product) {
        $productId = $product['id'];
        $productQuantity = $product['quantity'];

        // Retrieve current quantity from database
        $sql = "SELECT ProductQuantity FROM Products WHERE ProductsID = '$productId';";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $currentQuantity = $row['ProductQuantity'];

            // Decrease quantity
            $newQuantity = $currentQuantity - $productQuantity;

            // Update quantity in database
            $updateSql = "UPDATE Products SET ProductQuantity = '$newQuantity' WHERE ProductsID = '$productId';";

            if (mysqli_query($conn, $updateSql)) {
                echo "Record Updated Successfully";
            } else {
                echo "Error Updating Record: " . mysqli_error($conn);
            }
        } else {
            echo "Product ID not found in database.";
        }
    }

    // Clear the cart after checkout
    unset($_SESSION['cart']);

   
    header('Location:checkoutpagemain.php');
    exit();

} else {
    echo "No products in the cart to checkout.";
}
?>