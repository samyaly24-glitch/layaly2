
<?php
 ob_start();
 session_start();
 require_once 'dbconnect.php';
 
 // if session is not set this will redirect to login page
 if( !isset($_SESSION['user']) ) {
  header("Location: index.php");
  exit;
 }
 // select loggedin users detail
 $res=mysql_query("SELECT * FROM users WHERE userId=".$_SESSION['user']);
 $userRow=mysql_fetch_array($res);

 // select img,album and price




$_SESSION['date'] = $_POST['date'];
$date = $_SESSION['date'];

$res2=mysql_query("SELECT *
FROM bill
WHERE Photography_Date = '$date' 
");


$res3=mysql_query("SELECT SUM(cost), SUM(rest_money),SUM(cash_Money)  FROM bill WHERE Photography_Date = '$date' ");





?>
<!DOCTYPE html>
<html>
<head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>مرحبا - <?php echo $userRow['userName']; ?></title>
        <link rel="icon" href="favicon.gif" type="image/gif" sizes="16x16">
        <link rel="stylesheet" href="css/bootstrap.css" />
        <link rel="stylesheet" href="css/rtl.css" />
        <link rel="stylesheet" href="css/style.css" />
        <link href="https://fonts.googleapis.com/css?family=Cairo" rel="stylesheet">
        <link href="css/myprintstyle.css" rel="stylesheet">
        <link rel="stylesheet"  href="css/print_A4.css"  />


    
<style>
table {
width: auto;
}

th {
    text-align: right;
}
</style>
    
    
    <!--[if lt IE 9]>
      <script src="js/html5shiv.min.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->

</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top" >

      <div class="container">

        <div id="navbar" class="navbar-collapse collapse">
        <span class="logo">استديو ليالى الحلميه</span>
          <ul class="nav navbar-nav ">
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
     <span class="glyphicon glyphicon-user"></span>&nbsp; مرحبا <?php echo $userRow['userName']; ?> &nbsp;<span class="caret"></span></a>
              <ul class="dropdown-menu">
                <li><a href="logout.php?logout"><span class="glyphicon glyphicon-log-out"></span>&nbsp;تسجيل خروج</a></li>
              </ul>
            </li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav> 


  <!---- start  Table ---->
    <section class="allbox text-center  ">
               <div class="container " >
            <div class="row report"  align="center">
        
 <?php       

        echo "ايصالات يوم" . "<br>";
        echo $date;
                
echo "<table  cellpadding='1' cellspacing='1' border='3'>  ";
  echo"<tr>";
    echo"<th><font color=\"#CC3333\"><strong>  رقم الايصال</th>";
   echo"<th><font color=\"#CC3333\"><strong>اسم العميل</th>"; 
    echo"<th><font color=\"#CC3333\"><strong>تاريخ الاستلام</th>";
    echo"<th><font color=\"#CC3333\"><strong>التكلفه</th>"; 
    echo"<th><font color=\"#CC3333\"><strong>المبلغ المدفوع</th>"; 
    echo"<th><font color=\"#CC3333\"><strong>المبلغ المتبقى</th>";
    echo"<th><font color=\"#CC3333\"><strong>ملاحظات</th>";

  echo"</tr>";
                
while ($row = mysql_fetch_assoc($res2)) 
{
    echo "<tr>";
	   echo "<td>" . $row['bill_id'] . "</td>";
	   echo "<td>" . $row['Client_Name'] . "</td>"; 
	   echo "<td>" . $row['Photography_Receipt']. "</td>"; 
	   echo "<td>" . $row['cost'] . "</td>"; 
	   echo "<td>" . $row['cash_Money'] . "</td>"; 
	   echo "<td>" . $row['rest_money'] . "</td>"; 
	   echo "<td>" . $row['Notes'] . "</td>"; 

    echo "</tr>";
    
    
}
                
echo "</table>";
echo "<br>";
echo "<table  cellpadding='1' cellspacing='1' border='3'>  ";
    while($row2 = mysql_fetch_assoc($res3)) {

    echo "<tr>";
	   echo "<td><font color=\"#CC3333\"><strong>" . "اجمالى التكاليف " . "</td>";
	   echo "<td>" . $row2['SUM(cost)'] . "</td>"; 
	   echo "<td><font color=\"#CC3333\"><strong>" . "باقى النقدى" . "</td>"; 
	   echo "<td>" . $row2['SUM(rest_money)'] . "</td>"; 
	   echo "<td><font color=\"#CC3333\"><strong>" . "صافى النقدى" . "</td>"; 
	   echo "<td>" . $row2['SUM(cash_Money)'] . "</td>";     echo "</tr>";
                

}  

               
echo "</table>";
                
                
                
                
  

                
                
                
?>
	
	<br />
	<br />

	<a href="javascript:window.print()"><img src="" alt="print this page" id="print-button" /></a>
        
        
        
        
                   </div>
        </div>
    </section>
    <!---- end  Table  ---->



    
    
    


        <!---- start footer --->
<footer></footer>
  <div  class="back">
     <a href="inventory.php">  <button type="button" class="btn btn-info" >عوده الى قائمه الجرد</button> </a> 
  </div>
    <!---- end footer  ---->
    
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>





	
	


 