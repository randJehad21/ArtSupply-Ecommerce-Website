<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
			background-image: url(pic/10.png);
        }
        .container {
           padding: 20px;
           border-radius: 8px;
           box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
           max-width: 400px;
           margin: 8% auto 20px auto;
           background: blure;
           background-color: rgba(255, 255, 255, 0.5);
           -webkit-backdrop-filter: blur(10px);
           backdrop-filter: blur(0px);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2b1823;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            color: yellow;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        span {
            color: red;
        }
        input[type="submit"] {
            background-color: #2b1823;
            color: white;
            padding: 14px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: maroon;
        }
        p {
            text-align: center;
            margin-top: 0;
            color: maroon;
        }
        p a {
            color: maroon;
        }
    </style>
</head>
<body>

<?php
session_start();

// Check if user is already logged in, redirect to dashboard or homepage
if(isset($_SESSION['email'])) {
    header("location: homepage.php"); // Assuming dashboard.php is your dashboard page
    exit;
}
// Check if user is already logged in, redirect to dashboard if true
if(isset($_SESSION['username'])) {
    header("location: homepage.php");
    exit;
}

// Check if form is submitted for login
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include config file
    require_once "config.php";
    
    // Validate email and password
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    
    // Prepare a select statement
    $sql = "SELECT id, email, password FROM users WHERE email = ?";
    
    if($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("s", $param_email);
        
        // Set parameters
        $param_email = $email;
        
        // Attempt to execute the prepared statement
        if($stmt->execute()) {
            // Store result
            $stmt->store_result();
            
            // Check if email exists, if yes then verify password
           if($stmt->num_rows == 1) {                    
                // Bind result variables
                $stmt->bind_result($id, $email, $stored_password);
                if($stmt->fetch()) {
                    // Compare the password entered by the user with the stored password
                    if($password === $stored_password) {
                        // Password is correct, so start a new session
                        session_start();
                        
                        // Store data in session variables
                        $_SESSION["id"] = $id;
                        $_SESSION["email"] = $email;                            
                        
                        // Redirect user to homepage.php page
                        header("location:homepage.php");
                        exit;
                    } else {
                        // Display an error message if password is not valid
                        echo "<p>Invalid password.</p>";
                    }
                }
            } else {
                // Display an error message if email doesn't exist
                echo "<p>No account found with that email.</p>";
            }
        } else {
            echo "<p>Oops! Something went wrong. Please try again later.</p>";
        }
    }
    
    // Close statement
    $stmt->close();
    
    // Close connection
    $conn->close();
}
?>

<div class="container">
    <h2>Login</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>    
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <input type="submit" value="Login">
        </div>
    </form>

    <h2>Sign Up</h2>
    <p>Don't have an account? <a href="signup.php">Sign up now</a>.</p>
</div>

</body>
</html>
