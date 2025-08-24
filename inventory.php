<?php

 ob_start();
 session_start();
 require_once 'dbconnect.php';

if(!isset($_POST['btn-login']))
{
header('Location:home.php');
    
     }else 
{
    
   $res=mysql_query("SELECT pass FROM pass ");
   $row=mysql_fetch_array($res);
   $count = mysql_num_rows($res); // if uname/pass correct it returns must be 1 row
   $password= $_POST['password'];
   if( $count == 1 && $row['pass']==$password ) {

    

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
 $res3=mysql_query("SELECT * FROM `type`");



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


  <!---- start  Table ---->
    <section class="allbox text-center">
        <div class="container">
            <div class="row">
                
                
                <h2>الجرد</h2>
              
                                <!--------------------------------------عرض ايصالات يومى------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".inventory_day">   ايصالات اليوم</button>

                            <div class="modal fade inventory_day" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel"> عرض الايصالات يوميا</h3>
                                      </div>
                               
                                    <form action="inventory_day.php" method="POST">
                                        
                                        
                                            <div class="input-group">                                     
                                                <label  class="input-group-addon"> اختر اليوم </label>
                                                <input type='date' class="form-control"  required  name="date"/>
                                            </div>
                                    
                                    
                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">بحث </button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------  عرض ايصالات يومى------------------------------------------------->
                <!--------------------------------------عرض  نقدى ------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".cash">نقدى اليوم</button>

                            <div class="modal fade cash" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel"> النقدى  </h3>
                                      </div>
                               
                                    <form action="inventory_day_cash.php" method="POST">
                                        
                                        
                                            <div class="input-group">                                     
                                                <label  class="input-group-addon"> اختر اليوم </label>
                                                <input type='date' class="form-control"  required  name="date"/>
                                            </div>
                                    
                                    
                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">بحث </button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------  عرض نقدى------------------------------------------------->
                
                <!--------------------------------------جرد يومى------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target=".inv_day">جرد يومى</button>

                            <div class="modal fade inv_day" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">جرد يومى</h3>
                                      </div>
                               
                                    <form action="inventory_day_gard.php" method="POST">
                                        
                                        
                                            <div class="input-group">                                     
                                                <label  class="input-group-addon"> اختر اليوم </label>
                                                <input type='date' class="form-control"  required  name="date"/>
                                            </div>
                                    
                                    
                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">بحث</button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------جرد يومى------------------------------------------------->
                
                
              
                
             
                <!--------------------------------------جرد عام------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target=".inv_month">جرد عام</button>

                            <div class="modal fade inv_month" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">جرد عام</h3>
                                      </div>
                               
                                    <form action="inventory_month_gard.php" method="POST">
                                        
                                        
                                            <div class="input-group">                                     
                                                <label  class="input-group-addon"> اختر من </label>
                                                <input type='date' class="form-control"  required  name="date_from"/>
                                            </div>
                                    
                                            <div class="input-group">                                     
                                                <label  class="input-group-addon"> اختر الى </label>
                                                <input type='date' class="form-control"  required  name="date_to"/>
                                            </div>
                                        
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">بحث</button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------جرد عام------------------------------------------------->
                

    
                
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
<?php ob_end_flush(); 

 }else 
{



        header('Location:home.php');



}}