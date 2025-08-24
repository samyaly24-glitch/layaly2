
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


$bill_id = $_SESSION['last_id'];



$res2=mysql_query("SELECT *
FROM bill_type
INNER JOIN type ON bill_type.type_name = type.type_name
WHERE bill_id = $bill_id 
");





 $res3=mysql_query("SELECT * FROM bill WHERE bill_id = $bill_id ");
 $roww=mysql_fetch_array($res3);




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
        echo "<h2>استديو ليالى الحلميه</h2>" ;
        echo "إداره محمد على". "<br>";
        echo "01003650522";
        
echo "<table  cellpadding='1' cellspacing='1' border='3'>";
       echo "<tr><td><font color=\"#CC3333\"><strong>  رقم الايصال: </strong></font><td>".$roww['bill_id']  ."</td></tr>"; 
	   echo "<tr><td><font color=\"#CC3333\"><strong> الاسم : </strong></font><td>".$roww['Client_Name'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> تاريخ التصوير : </strong></font><td>".$roww['Photography_Date'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> تاريخ التسليم: </strong></font><td>".$roww['Photography_Receipt'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> الاجمالى: </strong></font><td>".$roww['cost'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> المبلغ المدفوع: </strong></font><td>".$roww['cash_Money'] ."</td></tr>";
	   echo "<tr><td><font color=\"#CC3333\"><strong> المبلغ المتبقى: </strong></font><td><font color=\"#2333eb\">".$roww['rest_money'] ;
	   echo "<tr><td><font color=\"#CC3333\"><strong>ملاحظات : </strong></font><td><font color=\"#9a9b7c\">".$roww['Notes'] ;



while ($row = mysql_fetch_assoc($res2)) 

{
    echo "<tr><td>";
	   echo "<font color=\"#CC3333\"><strong>   النوع : </strong></font>". $row['type_name']."<td>"; 
	   echo "<font color=\"#CC3333\"><strong>   العدد: </strong></font>". $row['Numbere']. " &nbsp;&nbsp;&nbsp; ";
	   echo "<font color=\"#CC3333\"><strong>   الرقم : </strong></font>". $row['img_num'];


}
                
   	echo "</table>";   
	echo "*ملحوظه : يلغى الايصال بعد مضى شهر من تاريخه - النيجاتيف من حق الاستديو";
                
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
     <a href="Home.php">  <button type="button" class="btn btn-info" >عوده الى القائمه الرئيسيه</button> </a> 
  </div>
    <!---- end footer  ---->
    
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>





	
	


 