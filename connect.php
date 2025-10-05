<style>
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center; /* Center horizontally */
        align-items: center; /* Center vertically */
		background-image: url(pic/11.png);
    }

    .message-box {
        background-color: #e8dfdf;
  color: #072a7e;
  padding: 50px;
  border: 9px solid #d8cbcb;
  border-radius: 5px;
  text-align: center;
  font-size: 18px;
    }
</style>

<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $area = $_POST['area'];
    $message_type = $_POST['message_type'];
    $message_content = $_POST['message_content'];

    // Database connection parameters
    $servername = "localhost"; // Change this to your database servername
    $username = "root"; // Change this to your database username
    $password = ""; // Change this to your database password
    $dbname = "ArtSupplies"; // Change this to your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL statement
    $sql = "INSERT INTO contact (name, email, mobile, area, message_type, message_content)
            VALUES ('$name', '$email', '$mobile', '$area', '$message_type', '$message_content')";

    // Execute SQL statement
    if ($conn->query($sql) === TRUE) {
    // Display success message in a styled box
    echo '<div class="overlay">';
    echo '<div class="message-box">';
    echo "Your message was submitted successfully. <br>";
    echo '<a href="contact.php">Back to the form</a>';
    echo '</div>';
    echo '</div>';
	// Redirect back to the form after 5 seconds
        header("refresh:5;url=contact.php");
        exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

    // Close connection
    $conn->close();
}
?>


