<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "layaly_alhelmea";


    $type_name = $_POST['type'];
    $price =$_POST['price'];



try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO type (type_name, price)
    VALUES ('$type_name', ' $price')";
    // use exec() because no results are returned
    $conn->exec($sql);
    echo "New record created successfully";
    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }

	header('Location:edittype.php');


$conn = null;
?>