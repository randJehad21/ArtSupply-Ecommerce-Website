<!DOCTYPE html>
<!--Raghad-->
<html>
<head>
    <link rel="stylesheet" href="ProductStyle.css"> 
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">    <meta charset="UTF-8">
      <script>
        function showBranches() {
            var location = document.getElementById("location").value;
            var branches = document.getElementById("branches");
            var selectedBranch = branches.value;
            var iframe = document.getElementById("mapIframe");

            // Update iframe source based on selected branch
            if (location === "riyadh") {
                if (selectedBranch === "Al Hamra branch") {
                    iframe.src = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11884.596733763245!2d46.59345744914042!3d24.861155543773165!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2ee600c7e2d313%3A0x1df5348179574feb!2z2KzYp9mF2LnYqSDYp9mE2YrZhdin2YXYqQ!5e0!3m2!1sar!2ssa!4v1669031035179!5m2!1sar!2ssa";
                } else if (selectedBranch === "An Narjis branch") {
                    iframe.src = "https://g.co/kgs/vm3ytNr";
                } else if (selectedBranch === "") {
                     iframe.src = "https://g.co/kgs/XGDRfeX";
                }
            } else if (location === "jeddah") {
               if (selectedBranch === "Al-Safa branch") {
                    iframe.src = "https://g.co/kgs/D14xxtZ";
                } else if (selectedBranch === "Al-Rehab branch") {
                    iframe.src = "https://g.co/kgs/JCmiFfe";
                } else if (selectedBranch === "Al-Ruwais branch") {
                     iframe.src = "https://g.co/kgs/UtjDVxZ";
                }
            }
        }

        // Populate branches based on selected location
        function populateBranches() {
            var location = document.getElementById("location").value;
            var branches = document.getElementById("branches");

            // Clear previous branches
            branches.innerHTML = "";

            // Add branches based on selected location
            if (location === "riyadh") {
                var riyadhBranches = ["Al Hamra branch", "An Narjis branch", "Ar Rayyan branch"];
                for (var i = 0; i < riyadhBranches.length; i++) {
                    var option = document.createElement("option");
                    option.text = riyadhBranches[i];
                    branches.add(option);
                }
            } else if (location === "jeddah") {
                var jeddahBranches = ["Al-Safa branch", "Al-Rehab branch", "Al-Ruwais branch"];
                for (var j = 0; j < jeddahBranches.length; j++) {
                    var option = document.createElement("option");
                    option.text = jeddahBranches[j];
                    branches.add(option);
                }
            } // Add more locations and branches if needed
        }
    </script>
    
    
<style>

   
.LocationPlace {
    text-align: center;
}
    .LocationPlace h1,p{
        margin-top:5rem ;
        display: flex;
        justify-content: center;
    }

    
    .btnLocation{
        text-align: center; 
        margin: 0 auto; 
    display: block;
    }

    .fa-map-marker{
        font-size: 40px;
    }

</style>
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

       <!--location-->
<div class="LocationPlace">
   <h1 style="color: whitesmoke; font-size: 22px;"><i class="fa fa-map-marker"></i></h1>
   <br><br>
    <label for="location" style= "color: whitesmoke; font-size: 18px; "> City &nbsp <i class="fa fa-street-view"></i>
    </i>
    </label> <br> <br>
    <select id="location" onchange="populateBranches(); showBranches();">
        <option value="" style="color: whitesmoke; font-size: 16px;"> --Select Location--</option>
        <option value="riyadh">Riyadh</option>
        <option value="jeddah">Jeddah</option>
        <!-- Add more locations here -->
    </select>

    <br><br>

    <label for="branches" style="color: whitesmoke; font-size: 18px;">Branches  &nbsp <i class="fa fa-building"></i></label> <br> <br>
    <select id="branches" onchange="showBranches();">
        <option value="">-- Please select a location first --</option>
    </select>
<br><br>
    <section class="text-center">
        <div class="row">
            <div class="col-lg-5">
                <iframe id="mapIframe" src="" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
        
    </div>
        
    <footer>
        <p class="paraG" >Contact Information:</p>
        <button id="demo" class="btn btnLocation" onclick="myFunction()">Click here</button>

        <script>
            function myFunction() {
                document.getElementById("demo").innerHTML = " <p> Riyadh, RUH 10012, KSA <br> + 966 5555555 <br> artsuplliers@gmail.com <p> ";
            }
        </script>
    </footer>

    <script>
        // Call populateBranches initially
        populateBranches();
    </script>
  
    
</div>
    
    
</body>
 
</html>