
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







$res1=mysql_query("SELECT SUM(cash_Money)  FROM bill WHERE Photography_Date = '$date' "); // ايرادات الايصالات
 $row1=mysql_fetch_array($res1);


$res2=mysql_query("SELECT SUM(total) FROM fawry_bill WHERE Photography_Date = '$date' "); // اجمالى الفورى
 $row2=mysql_fetch_array($res2);


$res3=mysql_query("SELECT SUM(Cash_Moni) FROM cash_in WHERE timee = '$date' "); // اجمالى النقدى ايداع
 $row3=mysql_fetch_array($res3);

$res4=mysql_query("SELECT SUM(Cash_Moni) FROM cash_out WHERE timee = '$date' "); // اجمالى النقدى خارج
 $row4=mysql_fetch_array($res4);






$totalmonyin = $row1['SUM(cash_Money)'] + $row2['SUM(total)'] + $row3['SUM(Cash_Moni)'] ;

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
        <link rel="stylesheet"  href="css/print_A6.css"  />


    
    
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


        echo "<h3>جرد يومى</h3>"; 
                echo $date ;
                
echo "<table  cellpadding='1' cellspacing='1' border='3'>";
       echo "<tr><td><font color=\"#CC3333\"><strong>  اجمالى ايرادات الايصالات : </strong></font><td>".$row1['SUM(cash_Money)']  ."</td></tr>"; 
	   echo "<tr><td><font color=\"#CC3333\"><strong> اجمالى الفورى : </strong></font><td>".$row2['SUM(total)'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> اجمالى النقدى ايداع : </strong></font><td>".$row3['SUM(Cash_Moni)'] ."</td></tr>"; 

    echo "<tr><td>";
        echo "<font color=\"#CC3333\"><strong> الاجمالى";
    echo "<td>";
        echo  $totalmonyin ; 
    echo "</tr></td>";

                
    echo "<tr><td>";
        echo "<font color=\"#3345cc\"><strong>اجمالى النقدى خارج  -";
    echo "<td>";
        echo  $row4['SUM(Cash_Moni)'] ; 
    echo "</tr></td>";
                

    echo "<tr><td>";
        echo "<font color=\"#CC3333\"><strong> صافى الايرادات  ";
    echo "<td>";
        echo   $totalmonyin - $row4['SUM(Cash_Moni)']  ; 
    echo "</tr></td>";                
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





	
	


 