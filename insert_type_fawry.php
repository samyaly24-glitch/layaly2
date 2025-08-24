<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "layaly_alhelmea";


    $fawry_type = $_POST['type'];



try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO fawry_type (fawry_type)
    VALUES ('$fawry_type')";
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