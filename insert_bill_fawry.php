
<?php
session_start(); 


if(isset($_POST['submit_row']))
{

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "layaly_alhelmea"; 



    
    
date_default_timezone_set("Africa/Cairo");

    
    

             $datenow = date('Y-m-d');

			 $mySelect = $_POST['mySelect'];  
			 $number = $_POST['number'];  
			 $total_fawry = $mySelect * $number;

			 $num2 = $_POST['num2'];  




try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO fawry_bill (fawry_type, num, Photography_Date , total ,img_num  )
    VALUES ('$mySelect', '$number', '$datenow' ,'$total_fawry','$num2')";
    // use exec() because no results are returned
    $conn->exec($sql);
    $last_id = $conn->lastInsertId();
    $_SESSION['last_id'] = $last_id;
    
    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }


header('Location:report_fawry.php');


			


 }


    

