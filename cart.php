
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="ProductStyle.css"> 
<!--For button add to cart-->

<!--for the product rating-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">    <meta charset="UTF-8">
    <title>Cart page</title>
   
</head>

<body>
 <!--menu bar-->
 <!--menu bar-->
 <header class="header">
    <div class="container">
        <nav>
            <h1 class="name">Art<span>Supplies.</span></h1>
            <ul id="MenuItems">
                
                <li><a href="homepage.php">Home</a></li>
                <li><a href="LocationBranch.php">Branches</a></li>
                <li><a href="Categories.php">Categories</a></li>
                <li><a href="ProductPage.php">Product</a></li>
                <li><a href="contact.php">ContactUs</a></li>
                <?php
                session_start();
                if (isset($_SESSION['email'])) {
                    //echo '<li><a href="#">Welcome, ' . $_SESSION['email'] . '</a></li>';
                    echo '<li><a href="logout.php" style="color: maroon;text-decoration: underline;">Logout</a></li>';
                } else {
                    // If user is not logged in, display New User/Login button
                    echo '<li><a href="login.php" style="color: maroon;text-decoration: underline;">New User/Login</a></li>';
                }
                ?>
                <li class="cart"><a href="cart.php"><i class="fa fa-shopping-cart"></i></a></li>
            </ul>

            <div class="userIcon">
                <?php
                if (isset($_SESSION['email'])) {
                    // If user is logged in, display profile picture or icon
                    echo '<a href="#"><img src="pic/profile2.png" alt="profile picture"/></a>';
                }
                ?>
            </div>
        </nav>
    </div>
</header>

      
      
          <!--End of header -->

    <!--Car item -->

    <?php
session_start();

// Function to remove product from cart
function removeFromCart($index) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
}

// Remove product from cart if remove button is clicked
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    removeFromCart($index);
    header('Location: cart.php');
    exit();
}
?>



   
    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <div class="cartPage">
        <table>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Remove</th>
            </tr>
            <?php foreach ($_SESSION['cart'] as $index => $product): ?>
                <tr>
                    <td><img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 50px;"></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['price']*$product['quantity'].' $' ;?></td>
                    <td><?php echo $product['quantity']; ?></td>
                    <td><a href="cart.php?remove=<?php echo $index; ?>"><i class="fa fa-trash-o"></i></a></td>
                </tr>
                <?php 
           endforeach; ?>

        </table>
        
        </div>
        <div class="totalPrice">
<?php
 
 foreach ($_SESSION['cart'] as $index => $product){
    $SubTolal+= $product['price']*$product['quantity'];
 }

$Tax= $SubTolal*0.15;
$Total=$SubTolal+$Tax;

      echo  "<table>
            <tr>
            <td>Subtotal</td>

            <td>$SubTolal</td>
            
            </tr>
<tr>
            <td>Tax</td>
            <td>$Tax</td>
            </tr>
<tr>
            <td>Total</td>
            <td>$Total</td>
            </tr>
        </table>
        </div>"

     
        ?>

 <form method="post" action="checkout.php">
    <button type="submit" name="checkout" class="check">Checkout</button>
  
    <?php else: ?>
        <div class="cartPageP">

        <p>Your cart is empty <i class="fa fa-shopping-cart"></i>, Add some items <a href="productPage.php"><i class="fa fa-hand-o-up"></i> </a></p>
        </div>

        
    <?php endif; ?>
   
</body>
</html>


    