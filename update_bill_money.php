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
    $cash =$_POST['cash'];




$sql = "SELECT rest_money,cash_Money FROM bill Where bill_id = $bill_id";
$result = $conn->query($sql);

$row = $result->fetch_assoc();





$money = ( $row["rest_money"] - $cash );


$money2 = ( $row["cash_Money"] + $cash );




$sql = "UPDATE bill SET rest_money = $money , cash_Money = $money2
WHERE bill_id = $bill_id ";

if ($conn->query($sql) === TRUE) {
    echo "The record UPDATE successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


				header('Location:home.php');


?>