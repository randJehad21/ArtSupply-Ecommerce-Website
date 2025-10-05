<!DOCTYPE html>
<!--nour-->
<html lang="en">
<head>
    

    <link rel="stylesheet" href="ProductStyle.css"> 

    <link rel="stylesheet" href="StilHomePage.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/fontawesome.min.css">
<!--For button add to cart-->
  
<!--for the product rating-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">    <meta charset="UTF-8">
    <title>HomePage</title>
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


<br>
<br>
<br>
<!--the uper section in the home page-->

<div class="bacUpHom">
<div class="rowHome">

<div class="col-2">
<h1>add a special touch <br>to your art</h1>
<p>Art is not just mixing colos.It is a way to express your feelings .<br> On a piece of art of your own making.</p>
<a href="ProductPage.html" class="ExpHomBtn">Explore now &#8594;</a>
</div>
<div class="col-2">
<img src="pic/2.jpg">
</div>

</div>
</div>
<!---medal section in home page---->

</div>
<div class="CatHom">
    <div class="SmallHom-container">
        <div class="rowHome">

            <div class="col-3"><img src="pic/b1.jpeg"width="300" height="400" ></div>
            <div class="col-3"><img src="pic/box1.jpeg"width="300" height="400" ></div>
            <div class="col-3"><img src="pic/box2.jpeg" width="300" height="400"></div>
          </div>

    </div>
    

</div>

<!--medal section product in home page-->
<!--
<div class="SmallHom-container">
   <h1 class="titHomPro">Feaatured products</h1> 
   <div class="rowHome">
   <div class="col-4">
    <img src="br3.jpeg"width="200" height="380">
    <h4>Multi-use painting brushes</h4>
    <div class="ratHomPro">
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star-o"></i>
       <p>$40</p>
    </div>
</div>
<div class="col-4">
    <img src="br4.jpeg"width="200" height="380">
    <h4> painting brushes on wooden</h4>
    <div class="ratHomPro">
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star-o"></i>
       <p>$40</p>
    </div>
</div>
<div class="col-4">
    <img src="br5.jpeg"width="200" height="380">
    <h4> painting brushes</h4>
    <div class="ratHomPro">
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star-half-o"></i>
       <p>$30</p>
    </div>
</div>
<div class="col-4">
    <img src="item1.jpg"width="200" height="380">
    <h4>watercolor pens</h4>
    <div class="ratHomPro">
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star" ></i>
        <i class="fa fa-star"></i>
       <p>$180</p>
    </div>
</div>

   </div>
  

</div>
-->

<div class="productItem">

    <!--first row-->
        <div class="row">
    
    <div class="col">
      <a href="Product-Details.html"> <img src="pic/item1.jpg"  alt="..." ></a>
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
     <a href="P2-details.html"> <img src="pic/item7.jpg"  alt="Plates Holder" ></a>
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
        <a href="P3-details.html">   <img src="pic/item8.jpg" alt="" ></a>
        <h4>  Marker Color - 40 markers </h4>
        <div class="rating">
            <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>
          </div>
          <p>20$</p>
    </div>
    </div>
<!--offers-->
<div class="offer">
<div class="SmallHom-container">
    <div class="rowHome">
        <div class="col-2"> <img src="pic/item3.jpg" class="offerImg"></div>
        <div class="col-2">
            <h1>Don't waste time check this exclusively offer </h1>
            <h2>crisis bag</h2>
            <small>A three-layer bag containing four different color sets and it is includ 48 pieces</small>
        <br>
            <a href="P15-details.html" class="ExpHomBtn">Buy Now &#8594;</a>
        </div>

    </div>
</div>
</div>
<br>
<br>

<!--about us-->
<br>
<br>
<br>
    
 
        <h1 class="titHomPro">ABOUT US</h1>
<br>
<br>
   
<div class="slider"> 
    <ul>
    <li>
        <img src="pic/ww.jpeg" height="300" width= "1100" />
        <h5>ART SUPPLIES</h5>
    </li>
        
    <li>
        <img src="pic/jh.jpeg"height="300" width= "1100" />
        <h5>"when it comes to art;its important not to hide madness"</h5>
    </li>
        
    <li>
        <img src="pic/nn.jpeg" height="300" width= "1100" />
        <h5>"lets color our world"</h5>
    </li>
        
    <li>
        <img src="pic/Wh.jpeg"height="300" width= "1100" />
        <h5>"there are moments that the words dont reach"</h5>
    </li>
        
    <li>
        <img src="pic/PM.jpeg" height="300" width= "1100" />
        <h5>"art is what ever you want it to be"</h5>
    </li>
    </ul>
    </div>
    
    <style type="text/css">
        div.slider
        {
         width:1100px;
        margin:auto;
        overflow: hidden
        }
   div.slider ul
        {
            padding: 0;
            width:5500px;
            list-style: none;
            position: relative;
            animation: sliding 10s ease-in-out infinite;
        }
        div.slider ul li
        {
            float:left;
            position:relative;
           
        }
       div.slider h5
        {
        margin: 0;
        background: #efefefef;
        padding: 15px;
        color: #333;
        text-align: center;
      
        bottom: 0;
        width:100%;
        }
        div.slider ul:hover{animation-play-state: paused;}
        
      @keyframes sliding
        {
              0%,20%{left:0} 
            20%,40%{left:-1100px;}
            40%,60%{left:-2200px;}
            60%,80%{left:-3300px;}
            80%,100%{left:-4400px;}
        }
        
    
    </style>
    <br>
    <br>
     <P style=" text-align: center;" class="pPp">We aim to provide you with what is needed so that you can reflect the beauty on the environment around you. <br>To make it easier for you to express yourself and your personality around you . To make the world full of life .</P>
    <br>
    <br>
    
    <!--<img src="ed.jpeg"height="150"width="1140" style="display: block; margin: auto;" >-->

    <br>
    <h1 class="titHomPro">ESTABLISH</h1>
    
    <p style=" text-align: center;" class="pPp">Art Supplies  began in 1994 as a small home decorating store in Riyadh, Saudi Arabia and now offers 9+ separate websites to fill the needs of an ever-growing demand for online shopping. With 25+ years of continuous growth, we now have over110,000 sq. ft. of warehouse space between our locations on the West and East Coast. This large amount of warehouse space gives us expanded opportunities to serve you better!</p>
    
    
      





<br>
<br>
<!--our names-->
<div class="ourNames">
   
    <h1 class="titHomPro">founders</h1>
    <br>
    <br>
<div class="SmallHom-container">
    <div class="rowHome">
        <div class="col-3">
            <i class="fa fa-quote-left"></i>
            <p>software engineeringstudent interested in web development and game development. high skills in criticalb thinking, problem-solving, teamwork,and prgramming skills </p>
            <img src="pic/imagesR.png" >
        <h3>Rand Jehad</h3>
        </div>
        
    </div>

</div>

</div>


<br>
<br>
<br>
<br>

<!--footer-->
<div class="footer">
<div class="CatHom">
    <div class="rowHome">
        <div class="footer-col-1">
            <h3>Download Our App</h3>
            <p>Download App for Android and iso.</p>
            <div class="appLogo">
                <img src="pic/android.png">
                <img src="pic/apple.png">
            </div>
        </div>

        <div class="footer-col-2">
            <img src="pic/Logo.jpeg" >
            <p>ART SUPPLIES</p>
        </div>

        <div class="footer-col-3">
            <h3>Useful Links</h3>
           <ul>
            <li>Copons</li>
            <li>Blog Post</li>
            <li>Return Policy</li>
            <li>Join Affiliate</li>
           </ul>
        </div>

        <div class="footer-col-4">
            <h3>follow us</h3>
           <ul>
            <li>Instagram</li>
            <li>Twitter</li>
            <li>tikTok</li>
          
           </ul>
        </div>

    </div>
    <hr>
    <p class="copyright">copyright 2024 </p>
</div>

</div>


    </body>

</html>
