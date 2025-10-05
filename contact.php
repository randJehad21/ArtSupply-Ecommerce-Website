<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
           max-width: 450px;
           margin: 2% auto 20px auto;
           background: blure;
           background-color: rgba(255, 255, 255, 0.5);
           -webkit-backdrop-filter: blur(10px);
           backdrop-filter: blur(0px);
        }
        h2 {
            text-align: center;
            color: #333;
        }


        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="email"],
        input[type="tel"],
        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background-color: #155073;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        input[type="submit"]:disabled {
            background-color: #b3abab;
            cursor: not-allowed;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container">

    <h2>Contact Us</h2>
<form action="connect.php" method="post" id="contactForm">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="mobile">Mobile:</label>
        <input type="tel" id="mobile" name="mobile" required>

        <label for="area">Area:</label>
        <input type="text" id="area" name="area" required>

        <label for="message_type">Type of Message:</label>
        <select id="message_type" name="message_type" required>
            <option value="General Inquiry">General Inquiry</option>
            <option value="Feedback">Feedback</option>
            <option value="Support">Support</option>
            <option value="Other">Other</option>
        </select>

        <label for="message_content">Message Content:</label>
        <textarea id="message_content" name="message_content" rows="4" required></textarea>

        <div class="checkbox-container">
            <input type="checkbox" id="not_robot" name="not_robot" required>
            <label for="not_robot">I am not a robot</label>
        </div>

        <input type="submit" value="Submit" id="submitButton" disabled>
			<h4><a href="homepage.php" style="
    text-align: right;
    float: right;
"> Back to the website</a></h4>

    </form>
    <script>
        document.getElementById("not_robot").addEventListener("change", function() {
            document.getElementById("submitButton").disabled = !this.checked;
        });
    </script>
</body>
</html>
