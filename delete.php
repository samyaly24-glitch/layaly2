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





	$type_id = $_POST['type_id'];





$sql = "DELETE FROM type 
WHERE type_id = $type_id ";

if ($conn->query($sql) === TRUE) {
    echo "The record DELETE successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


	header('Location:edittype.php');


?>