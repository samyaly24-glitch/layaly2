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





    $pass =$_POST['new_pass'];





$sql = "UPDATE pass SET pass = $pass";

if ($conn->query($sql) === TRUE) {
    echo "The record UPDATE successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


	header('Location:edittype.php');


?>