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





	$bill_id = $_POST['bill_id'];





$sql = "DELETE FROM bill 
WHERE bill_id = $bill_id ";

if ($conn->query($sql) === TRUE) {
    echo "The record DELETE successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


	header('Location:edittype.php');


?>