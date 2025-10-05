<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="ProductStyle.css"> 
<!--For button add to cart-->
  
<!--for the product rating-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">    <meta charset="UTF-8">
    <title>Product page</title>
</head>

<body>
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
                    // If user is logged in, display Welcome and Logout button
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

    <!---single product deatils---->

    <div class="small-container single-product">
<div class="arrow-row">
 <a href="ProductPage.php"><i class="fa fa-long-arrow-left"></i> </a>
</div>
<div class="row">
<!--Img col-->
    <div class="col">
        <img src="pic/item1.jpg"  alt="..." id="productImg">
        <div class="small-img-row">
            <div class="small-img-col">
                <img src="pic/p1-1.webp" class="smallImg">
            </div>
            <div class="small-img-col">
                <img src="pic/p1-2.webp" class="smallImg">
            </div>
            <div class="small-img-col">
                <img src="pic/p1-3.webp" class="smallImg">
            </div>
            <div class="small-img-col">
                <img src="pic/p1-4.jpeg" class="smallImg">
            </div>
            <div class="small-img-col">
                <img src="pic/item1.jpg" class="smallImg">
            </div>
        </div>
    </div>
    



<div class="col-2">
     <form action="addToCart.php" method="post">
    <p>Home / product</p>
    <br><br>
    <h1>Marker Color - 168 markers</h1>
    <h4>30.00$</h4>
<input type="number" name="product_quantity" value="<?php echo $product_quantity_from_db; ?>" min="1" max="30">
<!-- Hidden input fields for product information -->
<input type="hidden" name="product_id" value="1">
<input type="hidden" name="product_name" value="Marker Color - 168 markers">
<input type="hidden" name="product_price" value="30.00">
<input type="hidden" name="product_image" value="pic/item1.jpg">
<button type="submit" class="btn">Add To Cart</button>
</form>
<h3>Product Details <i class="fa fa-info-circle"></i></h3>
<br>
<p>168 Colors Dual Tip Art Markers, Alcohol Markers, <br>
    Sketch Markers Pens Permanent Alcohol Based Markers <br>
    With Case For Drawing Sketching, Black Barrel, <br>
    Party Favors, Christmas Ornaments, Home Decoration</p>

</div>


</div>
    </div>


    <!--JS for small image show -->

    <script>
        window.onload = function() {
            var productImg = document.getElementById("productImg");
            var smallImg = document.getElementsByClassName("smallImg");
    
            // Loop through each small image
            for (var i = 0; i < smallImg.length; i++) {
                // Attach click event listener to each small image
                smallImg[i].onclick = function() {
                    // Set the source of the product image to the clicked small image source
                    productImg.src = this.src;
                };
            }
        };
    </script>
    </body>
    </html>

