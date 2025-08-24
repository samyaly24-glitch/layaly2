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
 $res2=mysql_query("SELECT * FROM `type`");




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
        

        
  <div class="form-group">
 <div class="col-10 select">
     
  
    <label for="example-text-input" class="col-2 col-form-label">اختر المطلوب</label>&nbsp;
     
                <select class="form-control" id="imgSelect1"  >
                 <?php
                    while ($row = mysql_fetch_array($res2)) { ?>
                    <option  value="<?php echo $row[2];?>" ><?php echo $row[1];?></option>
                    <?php
                    } ?>
                 </select>

     
                    <span id=""> العدد</span> 
                    <input type="number" class="numbertype form-control bfh-number" id="num1" value="1" min="1" >


     
     <button id="btn2" type="button" class="btn btn-info"   onclick="add_row();" value="ADD ROW"    >اضافه الى الفاتوره</button>


  </div>
  </div>
      
<span>---------------------------------------------------------------------------------------</span><br><br>
  

<form id="frm_test" class="form-vertical" action="insert_bill.php" method="post">


  <div class="form-group">
  <div class="col-8">

    <label for="example-text-input" class="col-2 col-form-label">اسم العميل</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" class="form-control" id="formGroupExampleInput" placeholder="ادخل اسم العميل " name="name" required  autofocus="true">&nbsp;&nbsp;&nbsp;&nbsp;
    
            <label for="example-text-input" class="col-2 col-form-label">تاريخ التسليم </label>&nbsp;&nbsp;&nbsp;
            <input type='date' class=" form-control " min="<?php echo date('Y-m-d');?>" required name="date"/>  &nbsp;&nbsp;&nbsp;   
      
    <label>ملحوظه </label>&nbsp;&nbsp;&nbsp;
    <input type="text" class="form-control"  placeholder="اكتب هنا" name="note"   >&nbsp;&nbsp;&nbsp;
     </div>
    
  </div>         
    

    
    
    
 
 
<table class="toptable" id="myTable" >
  <tr>
    <td></td>
    <td>النوع</td>
    <td>سعر القطعه</td>
    <td>الكميه</td>
    <td>الاجمالى</td>
    <td>رقم الصوره</td>

  </tr>

</table>
  

    
<table id="bill_table" class="toptable">

    <tbody>
        
        
        
    </tbody>

    
</table>
    


      <br>
    
    




 
    
    <br>
    <br>
                  <label>الاجمالى</label> &nbsp;&nbsp;&nbsp;&nbsp;
            <p id="total_cash" class="total_fawry" >0</p>&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    
    <label>المبلغ المدفوع</label>&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" class="form-control"  placeholder="المبلغ المدفوع " name="paid_up" value="0" required  >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    

    <div  class="submitok">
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
    
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>