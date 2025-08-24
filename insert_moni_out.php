<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "layaly_alhelmea";


    $Cash_Moni = $_POST['Cash_Moni'];
    $description =$_POST['description'];

date_default_timezone_set("Africa/Cairo");

$datenow = date('Y-m-d');

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO cash_out (Cash_Moni, description , timee)
    VALUES ('$Cash_Moni', ' $description', ' $datenow' )";
    // use exec() because no results are returned
    $conn->exec($sql);
    echo "New record created successfully";
    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }

	header('Location:Home.php');


$conn = null;
?>