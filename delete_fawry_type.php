<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "layaly_alhelmea";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 





	$fawry_type = $_POST['fawry_type'];





$sql = "DELETE FROM fawry_type 
WHERE fawry_type = $fawry_type ";

if ($conn->query($sql) === TRUE) {
    echo "The record DELETE successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


	header('Location:edittype.php');


?>