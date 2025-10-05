


<style>
     .check{
        background-color: #6a18bc;
        color: white;
        padding: 10px;
        border-radius: 10px;
        max-width: 400px;
    }
    hr{
color: white ;

    }

</style>

<div class="check">
<h1 class="titHomPro">chekout </h1>  
<?php

if (isset($_POST['bill'])) {


/*if ($_SERVER['REQUEST_METHOD'] === 'POST') {*/
 $address=$_POST["address"];
 $Pay_Method=$_POST["Pay_Method"];
 echo"<p><b>address:</b>$address<br></p>";
 echo"<p><b>Pay Method:</b>$Pay_Method<br></p>";
 echo"<hr>";
 echo"<p>Thank you for shopping with us!</p>";

}


$mysql_host = 'localhost';
$mysql_user = 'root';
$mysql_pass = '';
$mysql_db = 'ArtSupplies';

$conn = mysqli_connect($mysql_host,$mysql_user,$mysql_pass,$mysql_db);



$query = "INSERT INTO Bills (Bill_ID, address, pay_mothed) VALUES (NULL, '$address', '$Pay_Method');";
if (mysqli_query($conn, $query)) {
    echo "<b> bill inserted successfully <br><br>";
}
else
{
	echo "<b> bill insertion Failed <br><br>";
	
}
?>
</div>
