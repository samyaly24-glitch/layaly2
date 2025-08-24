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
 $res2=mysql_query("SELECT * FROM `fawry_type`");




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


        <!---- start form --->
    <div class="form  form-group "  >
        
<h1 >ايصال فورى جديد</h1>
<br><br>


        
<form id="frm_test" class="form-vertical" action="insert_bill_fawry.php" method="post">

  <div class="form-group">
 <div class="col-10 select">
     
                    <br><br>

    <label for="example-text-input" class="col-2 col-form-label">اختر المطلوب</label>&nbsp;
     
                <select class="form-control" id="mySelect" onchange="myFunction8()" name="mySelect"  >
                <option value="">اختر النوع</option>
                 <?php
                    while ($row = mysql_fetch_array($res2)) { ?>
                    <option  value="<?php echo $row[0];?>" ><?php echo $row[0];?></option>
                    <?php
                    } ?>
                 </select>

     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <span id=""> العدد</span> &nbsp;&nbsp;
                    <input type="number" class="numbertype form-control bfh-number" name="number" id="numm" value="1" min="1" onclick="myFunction8()">&nbsp;&nbsp;&nbsp;

                    <span id="">الاجمالى </span> &nbsp;&nbsp;&nbsp;&nbsp;
                    <p id="total_fawry" class="total_fawry" name="total_fawry">0</p>&nbsp;&nbsp; جنيهاً
                   
     
     
                    <br><br>
                    <span id="" >رقم الصوره</span> <br>
                    <textarea rows='2' cols='16'  name='num2' required  class=" num2 numbertype form-control bfh-number " ></textarea>
     

  </div>
  </div>
      


        
    


    <div  class="submitok2">
    <button type="submit" name="submit_row" value="Submit" class="btn btn-success ">تأكيد</button>
    </div>

            

</form>

    </div>

        <!---- end form  ---->




        <!---- start footer --->
<footer></footer>
  <div  class="back">
     <a href="Home.php">  <button type="button" class="btn btn-info" >عوده الى القائمه الرئيسيه</button> </a> 
  </div>
    <!---- end footer  ---->
    
<script>
function myFunction8() {
    var x = document.getElementById("mySelect").value;
    var y = document.getElementById("numm").value;
var z = x * y;  
    
    document.getElementById("total_fawry").innerHTML = z ;
}
</script>
    
    
    
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>