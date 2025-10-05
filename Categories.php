<!DOCTYPE html>
<!--Raghad-->
<html>
<head>
    <link rel ="stylesheet" href="ProductStyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
<style>
 
.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-item {
    cursor: pointer;
    font-size: 20px;
    padding: 10px;
    border-bottom: 1px solid #ddd;
   /* Added transition */  transition: 0.3s; 
    /* Aligning categories to the left */
}

.category-item:hover {
    background-color: #d2b9c3; /* Darkening the background color */
    
}

.subcategory-list {
    display: none;
    list-style: none;
    padding: 0;
    margin: 0;
    margin-top: 10px;
}

.subcategory-list {
    display: flex;
    list-style-type: none;
    padding: 0;
}


.subcategory-item:last-child {
    margin-right: 0;
}

.category-item:hover .subcategory-list {
    display: block;
}

.category-item:hover .subcategory-item {
    color: #866F8D; /* Changing the font color when hovered */
}

.categoryDisplay {
  display: flex;
    max-width: 900px;
    margin: 0 auto;
    margin-top: 40px;
    padding-left: 0px;
/*    background: rgba(199, 162, 177, 0.7);*/
     background: transparent;
    border: 2px solid rgba(255,255,255, .2);
    backdrop-filter:blur(20px);
    box-shadow: 0 0 10px rgba(0, 0, 0, .2);
    border-radius: 10px;
    width: 800px;
    
}

.subcategory-item {
    margin-right: 20px;
}

.subcategory-item:last-child {
    margin-right: 0;
}

.subcategory-item img {
    opacity: 1;
}

.subcategory-item:hover img {
    opacity: 0.7;
}
</style>
</head>
   
<body>
   <div class="b1">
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

    
       <!--Category-->
  
  
  
  <div class="categoryDisplay">
    <ul class="category-list">
      <li class="category-item">
        Brushes
 
        <ul class="subcategory-list">
            <!---->
           
          <li class="subcategory-item">
            B003<br>
           <a href="P7-details.html"><img src="pic/br1.jpeg" alt="painting Brush " height="150" width="150"></a> 
          </li>
            
          <li class="subcategory-item">
            B007<br>
            <a href="P8-details.html"><img src="pic/brushe2.jpeg" alt="painting Brush " height="150" width="150"></a>
          </li>
          <li class="subcategory-item">
            B004<br>
            <a href="P9-details.html"><img src="pic/b1.jpeg" alt="Brush " height="150" width="150"></a>
               <li class="subcategory-item">
            B009<br>
            <a href="P13-details.html"><img src="pic/kit1.jpeg" alt="painting Brush " height="150" width="150"></a>
          </li>
       
            
        </ul>
      </li>
    
      <li class="category-item">
        chinese Tools
        <ul class="subcategory-list">
          <li class="subcategory-item">
            <br>
            <a href="P11-details.html"><img src="pic/chines.jpeg" alt="Canvas C300*400" height="150" width="150"></a>
          </li>
          <li class="subcategory-item">
            <br>
            <a href="P14-details.html"><img src="pic/magic1.jpeg" alt="Canvas C1080*1920" height="150" width="150"></a>
            </li>
              
         
        </ul>
      </li>
      
      <li class="category-item">
        Marker Package
        <ul class="subcategory-list">
          <li class="subcategory-item">
            168 markers<br>
            <a href="Product-Details.html"> <img src="image/item1.jpg" alt="Marker Package 168 markers" height="150" width="150"></a>
          </li>
          <li class="subcategory-item">
            40 markers<br>
            <a href="P3-details.html">  <img src="image/item8.jpg" alt="Marker Package 100 markers" height="150" width="150"></a>
          </li>
            <li class="subcategory-item">
            100 markers<br>
            <a href="P10-details.html"> <img src= "pic/pencil1.jpeg" alt="Marker Package 100 markers" height="150" width="150"></a>
          </li>
          
          <li class="subcategory-item">
            60 markers<br>
            <a href="P2-details.html"><img src="image/item7.jpg" alt="Marker Package 60 markers" height="150" width="150"></a>
              
          </li>
        </ul>
      </li>

      <li class="category-item">
        Marker Color
        <ul class="subcategory-list">
          <li class="subcategory-item">
            Watercolor<br>
            <a href="P15-details.html"><img src="pic/box1.jpeg" alt="Marker Color Watercolor" height="150" width="150"></a>
          </li>
          <li class="subcategory-item">
            Oil color<br>
            <a href="P12-details.html"> <img src="pic/paint1.jpeg" alt="Marker Color Oil color" height="150" width="150"></a>
          </li>
            
           
            <li class="subcategory-item">
                  Goachecolor<br>
                  <a href="P16-details.html"><img src="pic/last1.jpeg" alt="Marker Color Oil color" height="150" width="150"></a>
          </li>
            
        
        </ul>
      </li>
    </ul>
  </div>
    
       
       </div>
</body>

</html>