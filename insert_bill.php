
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
    
    
    
        $total = array_sum($_POST['total']); // الاجمالى


			 $name= $_POST['name']; //اسم العميل
			 $type= $_POST['type']; // النوع
			 $num= $_POST['num']; // العدد
			 $imgnum= $_POST['imgnum']; // رقم الصور
			 $date= $_POST['date']; // تاريخ التسليم 
			 $paid_up= $_POST['paid_up']; //  المبلغ المدفوع 
			 $note= $_POST['note']; //  ملحوظه  

             $Residual = $total - $paid_up ; // المتبقى



	    $_SESSION['name'] = $_POST['name'];
	    $_SESSION['type'] = $_POST['type'];
		$_SESSION['num'] = $_POST['num'];
		$_SESSION['total'] = $total ;
        $_SESSION['imgnum'] = $_POST['imgnum'];
        $_SESSION['date'] = $_POST['date'];
        $_SESSION['datenow'] = $datenow;
        $_SESSION['Residual'] = $Residual;
        $_SESSION['note'] = $note;






try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO bill (Client_Name, Photography_Date, Photography_Receipt , cost , cash_Money , rest_money , Notes )
    VALUES ('$name', '$datenow', '$date' ,'$total' , '$paid_up', '$Residual', '$note')";
    // use exec() because no results are returned
    $conn->exec($sql);
    $last_id = $conn->lastInsertId();
    $_SESSION['last_id'] = $last_id;
    
     for($i=0;$i<count($type);$i++)
 {
  if($type[$i]!=""  && $num[$i]!=""  && $imgnum[$i]!="")
  {
    $conn->exec( "INSERT INTO bill_type (bill_id, type_name, Numbere , img_num ) values ('$last_id','$type[$i]','$num[$i]','$imgnum[$i]')"); 
  }
 }
    
    


    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }




				header('Location:report.php');


 }


    

