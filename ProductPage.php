<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="ProductStyle.css"> 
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

    <!--product Add-->
   
    <div class="productHeader">
<div class="row">

    <h2>All Products</h2>

</div>
</div>

<div class="productItem">

<!--first row-->
    <div class="row">

<div class="col">
  <a href="Product-Details.php"> <img src="pic/item1.jpg"  alt="..." ></a>
  <h4> Marker Color - 168 markers</h4>
  <div class="rating">
    <i class="fa fa-star"></i>
  <i class="fa fa-star"></i>
<i class="fa fa-star"></i>
    <i class="fa fa-star-o"></i>
  </div>
  <p>30$</p>
</div>

<div class="col">
 <a href="P2-details.php"> <img src="pic/item7.jpg"  alt="Plates Holder" ></a>
 <h4> Marker Color - 60 markers</h4>
 <div class="rating">
    <i class="fa fa-star"></i>
  <i class="fa fa-star"></i>
<i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
  </div>
  <p>15$</p>
</div>

<div class="col">
    <a href="P3-details.php">   <img src="pic/item8.jpg" alt="" ></a>
    <h4>  Marker Color - 40 markers </h4>
    <div class="rating">
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
    <i class="fa fa-star-o"></i>
        <i class="fa fa-star-o"></i>
      </div>
      <p>20$</p>
</div>

<div class="col">
    <a href="P4-details.php"><img src="pic/item9.jpg" alt="..."></a>
    <h4> Water Color - 12 colors </h4>
    <div class="rating">
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
        <i class="fa fa-star-o"></i>
      </div>
      <p>25$</p>
</div>

    </div>

    <!--second row-->
    <div class="row">
<div class="col">
    <a href="P5-details.php"> <img src="pic/item10.jpg"  alt="..." ></a>
    <h4> Powder Water Color - 6 bottle </h4>
    <div class="rating">
      <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
  <i class="fa fa-star"></i>
  <i class="fa fa-star-half-o"></i>
</div>
    <p>50$</p>
</div>

<div class="col">
    <a href="P6-details.php"> <img src="pic/item6.jpg"  alt="..." ></a>
    <h4>  18 Colors Watercolor Paints</h4>
    <div class="rating">
      <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
      <i class="fa fa-star-half-o"></i>
    </div>
    <p>18$</p>
</div>

<div class="col">
    <a href="P7-details.php"> <img src="pic/br1.jpeg"  alt="..." ></a>
    <h4>  17Pcs Artist Paint Brush Set with <br>Carrying Black Case Paint Knife </h4>
    <div class="rating">
      <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
    <i class="fa fa-star-half-o"></i>
    <i class="fa fa-star-o"></i>
    </div>
    <p>34$</p>
</div>

<div class="col">
    <a href="P8-details.php"> <img src="pic/brushe2.jpeg"  alt="..." ></a>
    <h4>  NOVOLAN Paint Brush Set 18Pcs </h4>
    <div class="rating">
      <i class="fa fa-star"></i>
    <i class="fa fa-star"></i>
    <i class="fa fa-star-half-o"></i>
    <i class="fa fa-star-o"></i>
    </div>
    <p>24$</p>
</div>

    </div>

<!--Third row -->
<div class="row">
    <div class="col">
        <a href="P9-details.php"> <img src="pic/b1.jpeg"  alt="..." ></a>
        <h4> Andraw Easy to Use Drawing <br>Brush </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star-half-o"></i>
        </div>
        <p>80$</p>
    </div>

    <div class="col">
        <a href="P10-details.php"> <img src="pic/pencil1.jpeg"  alt="..." ></a>
        <h4> 176 Pcs Art Supplies </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
        </div>
        <p>55$</p>
    </div>

    <div class="col">
        <a href="P11-details.php"> <img src="pic/chines.jpeg"  alt="..." ></a>
        <h4> Whaline 18Pcs Chinese <br>Calligraphy Brushes Set  </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star-half-o"></i>
        </div>
        <p>60$</p>
    </div>

    <div class="col">
        <a href="P12-details.php"> <img src="pic/paint1.jpeg"  alt="..." ></a>
        <h4> KEFF Acrylic Paint Set for <br> Adults & Kids </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star-o"></i>
        </div>
        <p>140$</p>
    </div>

</div>

<!--fourth row-->
<div class="row">


    <div class="col">
        <a href="P13-details.php"> <img src="pic/kit1.jpeg"  alt="..." ></a>
        <h4> Arabest Drawing Pencils Set, <br>Sketch Pencils and Drawing Kit </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
        </div>
        <p>100$</p>
    </div>

    <div class="col">
        <a href="P14-details.php"> <img src="pic/magic1.jpeg"  alt="..." ></a>
        <h4> Aesthetic Scrapbook Kit </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star-half-o"></i>
      <i class="fa fa-star-o"></i>
        </div>
        <p>120$</p>
    </div>

   

    <div class="col">
        <a href="P15-details.php"> <img src="pic/box1.jpeg"  alt="..." ></a>
        <h4> Sunnyglade 145 Piece Deluxe <br>Art Set</h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
        </div>
        <p>200$</p>
    </div>

    <div class="col">
        <a href="P16-details.php"> <img src="pic/last1.jpeg"  alt="..." /></a>
        <h4> Empire 80 Pieces Colouring <br>Pencil Set </h4>
        <div class="rating">
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      <i class="fa fa-star"></i>
      <i class="fa fa-star-half-o"></i>
        </div>
        <p>42$</p>
    </div>
</div>
</div>

<!--Consumer comments-->
<div class="comments">
    <!--row of comments-->
<div class="row">
    <div class="col">
        <i class="fa fa-quote-left"></i>
        <p>"Absolutely thrilled with the quality <br> of art supplies I received!
             <br>The wide selection and reasonable prices 
             <br>make this website my go-to for all my creative projects.
             <br> Highly recommend!" </p>
        <div class="rating">
            <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star-half-o"></i>
          </div>
      <img src="pic/Anne.jpeg" alt="">
      <h3>Anne George</h3>
    </div>

    <div class="col">
        <i class="fa fa-quote-left"></i>
        <p>"Impressed by the fast shipping
            <br> and careful packaging of my order.<br>
             The paints and brushes I ordered <br>
             arrived in perfect condition,<br>
              and the colors are vibrant and true to description.
           <br>  Thank you for the excellent service!"</p>
        <div class="rating">
            <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
          </div>
      <img src="pic/Addam.avif" alt="">
      <h3>Addam Mashal</h3>

    </div>

    <div class="col">
        <i class="fa fa-quote-left"></i>
        <p>Fantastic experience shopping for art supplies here! <br>
            The user-friendly website made it easy to find<br>
             exactly what I needed, and the customer support team<br>
              was incredibly helpful in answering my questions. <br>
            Will definitely be back for more!"</p>
        <div class="rating">
            <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star-o"></i>
          </div>
      <img src="pic/Noah.jpeg" alt="">
      <h3>Addam Mashal</h3>

    </div>

    <div class="col">
        <i class="fa fa-quote-left"></i>
        <p>"Love this art supplies website! <br>
            The diverse selection and user-friendly interface
            <br> make shopping a pleasure.<br> Quick delivery and excellent service.
             <br>Will definitely shop here again!"</p>
        <div class="rating">
            <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star-o"></i>
          </div>
      <img src="pic/lorren.jpeg" alt="">
      <h3>Addam Mashal</h3>

    </div>
</div>
</div>

</body>
</html>