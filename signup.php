<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
        input[type="text"],
        input[type="password"],
        input[type="email"] {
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
            background-color: #800000;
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
// Database connection parameters
$servername = "localhost"; // Change this to your database servername
$username = "root"; // Change this to your database username
$password = ""; // Change this to your database password
$dbname = "artsupplies"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $password = $confirm_password = $email = "";
$username_err = $password_err = $confirm_password_err = $email_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter a username.";
    } else{
        $username = trim($_POST["username"]);
    }

    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else{
        $password = trim($_POST["password"]);
    }

    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm password.";     
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }

    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email address.";
    } else{
        $email = trim($_POST["email"]);
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $email_err = "Invalid email format.";
        }
    }
    
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($email_err)){
        
        $sql = "SELECT id FROM users WHERE email = ?";
        
        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("s", $param_email);
            $param_email = $email;
            
            if($stmt->execute()){
                $stmt->store_result();
                
                if($stmt->num_rows == 1){
                    $email_err = "This email is already registered.";
                } else{
                    // Proceed to insert new user
                    $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
                    
                    if($stmt = $conn->prepare($sql)){
                        $stmt->bind_param("sss", $param_username, $param_password, $param_email);
                        $param_username = $username;
                        $param_password = $password;
                        $param_email = $email;
                        
                        if($stmt->execute()){
                            header("location: login.php");
                            exit;
                        } else{
                            echo "Oops! Something went wrong. Please try again later.";
                        }
                        $stmt->close();
                    }
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<div class="container">
    <h2>Sign Up</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo $username; ?>" required>
            <span><?php echo $username_err; ?></span>
        </div>    
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="<?php echo $password; ?>" required>
            <span><?php echo $password_err; ?></span>
        </div>
        <div>
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" value="<?php echo $confirm_password; ?>" required>
            <span><?php echo $confirm_password_err; ?></span>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
            <span><?php echo $email_err; ?></span>
        </div>
        <div>
            <input type="submit" value="Sign Up">
        </div>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</div>

</body>
</html>
