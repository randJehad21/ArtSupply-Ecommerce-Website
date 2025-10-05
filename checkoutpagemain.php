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
    <title>checkout Page </title>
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

<!--conect the addres -->
<h1 class="titHomPro">chekout </h1>  




<style>
fieldset {
    /*background-color: rgba(156, 121, 245, 0.442);*/
      padding: 40px 0 20px;
      transform: translateY(-10px);

    }
    
    legend {
      background-color: rgb(251, 251, 251);
      
      color: #6a18bc;
      padding: 14px 14px;
      font-size:14px ;
    }
    
    input {
      margin: 5px;
    }

    input  {
        display: inline-block;
    /*background:radial-gradient(#c9d4e043,#6a18bc);*/
    color: rgba(59, 15, 117, 0.627) ;
    padding: 6px 20px;
    margin: 20px 0;
    border-radius: 20px;
    transition:0.5s;}
form{
    text-align: center;
}

    label{

    font-size: 16px;
    color:#f3f2f5;
    text-align: center;
    }

    fieldset{
        text-align: center;   
    }

    </style>
    </head>
    <body>
    
    
    
        <form action="checkoutpage.php" method="post">
     <fieldset>
        <legend>address:</legend>
      <textarea id="address" name="address" placeholder="Enter Your Address Details here!" rows="8" cols="100" ></textarea>

      <br>
      <br>
     </fieldset>
   
<br>
<br>
<br>


       
        <fieldset>
         <legend>payment method:</legend>
         
<input type="radio" id="carde" name="Pay_Method" value="credet_card">
<label for="carde" style="display: inline;">credet carde </label>
<center><input type="text" id="cardenum" name="cardenumber"placeholder="carde number" style="display: none;"  ></center>
<center><input type="text" id="expaierd_date" name="expaierddate"  placeholder=" expaierd date" style="display: none;"></center>
<center><input type="text" id="cvv" name="cvv" placeholder=" cvv" style="display: none;"></center>

<input type="radio" id="cash" name="Pay_Method" value="cash">
<label for="cash" style="display: inline;">cash</label><br>

<input type="radio" id="apple_pay" name="Pay_Method" value="apple_pay">
<label for="apple pay" style="display: inline;">apple pay</label><br><br>

   
<script>
    
    document.getElementById('carde').addEventListener('change', function(){
        if(this.checked){
            
            document.getElementById('cardenum').style.display='block';
         document.getElementById('expaierd_date').style.display = 'block';  
         document.getElementById('cvv').style.display = 'block';  
        } 
        
      else {
            
            document.getElementById('cardenum').style.display='none';
           document.getElementById('expaierd_date').style.display = 'none';  
           document.getElementById('cvv').style.display = 'none';  
      }
    });

    </script>

 </fieldset>



       
        
      
    
       <label for="coupon">coupon:</label>
       <input type="text" id="coupon" name="coupon" >
       
       <button class="btn" type="button" onclick="alert('verified')">verify</button>


       
       
      
       <br>
       <br>
      
       
       <input type="submit" value="submit"name="bill">

       

    </form>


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