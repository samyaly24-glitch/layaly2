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
 $res4=mysql_query("SELECT * FROM `fawry_type`");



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
                
                <!--------------------------------------Edit Price------------------------------------------------->
                
                <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box1">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-info" data-toggle="modal" data-target=".bs-editprice-modal-lg">تعديل اسعار</button>

                            <div class="modal fade bs-editprice-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">تعديل اسعار</h3>
                                      </div>
                               
                                    <form action="update.php" method="POST">
                                        <select class="form-control" id="imgSelect1" name="type_id"  >
                                        <option value="">اختر النوع</option>
                                         <?php
                                            while ($row = mysql_fetch_array($res2)) { ?>
                                            <option  value="<?php echo $row[0];?>" > <?php echo $row[1];?> بسعر    <?php echo $row[2];?> جنيهاً</option>
                                            <?php
                                            } ?>
                                         </select>                                    
                                    
                                    
                                      <div class="input-group">
                                        <span class="input-group-addon">السعر الجديد</span>
                                        <input type="text" class="form-control" name="new_price" placeholder="ادخل السعر " required  autofocus="true">
                                      </div>
                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل انت متاكد من تعديل السعر ؟؟')">تعديل السعر</button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------end price------------------------------------------------->
                <!--------------------------------------Add Type------------------------------------------------->

                
                <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-info" data-toggle="modal" data-target=".bs-example2-modal-lg">اضافه نوع</button>

                            <div class="modal fade bs-example2-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                  
                                  
                                  
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">اضافه نوع جديد</h3>
                                      </div>
                                                              
                                    <form action="insert.php" method="POST">

                                      <div class="input-group">
                                        <span class="input-group-addon">النوع الجديد</span>
                                        <input type="text" class="form-control" name="type" placeholder="ادخل النوع " required  autofocus="true">
                                      </div>

                                      <div class="input-group">                                     
                                        <span class="input-group-addon">ادخل السعر</span>
                                        <input type="text" class="form-control" name="price" placeholder="ادخل السعر " required  >                                    
                                      </div>
                                          
                                          
                                          <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">حفظ</button>
                                              </div>
                                         </div>                                     
                                    </form>
                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------end type------------------------------------------------->
                
                
                
                
                <!--------------------------------------Add Type fawry------------------------------------------------->

                
                <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box3">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-info" data-toggle="modal" data-target=".addfawry">اضافه فورى</button>

                            <div class="modal fade addfawry" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                  
                                  
                                  
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">اضافه نوع فورى</h3>
                                      </div>
                                                              
                                    <form action="insert_type_fawry.php" method="POST">

                                      <div class="input-group">
                                        <span class="input-group-addon">النوع الجديد</span>
                                        <input type="text" class="form-control" name="type" placeholder="ادخل النوع " required  autofocus="true">
                                      </div>
        
                                          <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary">حفظ</button>
                                              </div>
                                         </div>                                     
                                    </form>
                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------end type fawry------------------------------------------------->
                
                
                
                

                
                
                <!--------------------------------------حذف ايصال------------------------------------------------->
                
            <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box5">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target=".delet_bill">حذف ايصال</button>

                            <div class="modal fade delet_bill" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">حذف ايصال </h3>
                                      </div>
                               
                                    <form action="delete_bill.php" method="POST">
                                   
                                    
                                      <div class="input-group">
                                        <span class="input-group-addon">رقم الايصال</span>
                                        <input type="text" class="form-control" name="bill_id" placeholder="ادخل رقم الايصال ">
                                      </div>

                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
       <button type="submit" class="btn btn-primary"  onclick="return confirm('هل انت متأكد من حذف الايصال ؟؟!')"> حذف</button>

                                                  

                                                  
                                              </div>
                                         </div> 
                                    </form>
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                <!-------------------------------------- حذف ايصال ------------------------------------------------->
                
                
                
                <!--------------------------------------Delete------------------------------------------------->
                
            <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box4">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target=".bs-example5-modal-lg">حذف نوع</button>

                            <div class="modal fade bs-example5-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">حذف </h3>
                                      </div>
                               
                                    <form action="delete.php" method="POST">
                                   
                                        <select class="form-control" id="imgSelect1" name="type_id"  >
                                        <option value="">اختر النوع</option>
                                         <?php
                                            while ($row = mysql_fetch_array($res3)) { ?>
                                            <option  value="<?php echo $row[0];?>" > <?php echo $row[1];?> بسعر    <?php echo $row[2];?> جنيهاً</option>
                                            <?php
                                            } ?>
                                         </select>                                    
                                    

                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل انت متأكد من حذف النوع؟؟!!')" >حذف</button>
                                              </div>
                                         </div> 
                                    </form>
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                <!--------------------------------------end Delete------------------------------------------------->
                
                <!--------------------------------------حذف fawry------------------------------------------------->
                
            <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box6">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target=".del_fawry_type">حذف فورى</button>

                            <div class="modal fade del_fawry_type" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">حذف </h3>
                                      </div>
                               
                                    <form action="delete_fawry_type.php" method="POST">
                                   
                                        <select class="form-control" id="imgSelect1" name="fawry_type"  >
                                        <option value="">اختر النوع</option>
                                         <?php
                                            while ($row = mysql_fetch_array($res4)) { ?>
                                            <option  value="<?php echo $row[0];?>" > <?php echo $row[0];?></option>
                                            <?php
                                            } ?>
                                         </select>                                    
                                    

                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل انت متأكد من حذف النوع؟؟!!')" >حذف</button>
                                              </div>
                                         </div> 
                                    </form>
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                <!-------------------------------------- حذف fawry ------------------------------------------------->
                
                
                
   <!--------------------------------------Edit pass------------------------------------------------->
                
                <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box1">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target=".pass">تعديل الباسورد</button>

                            <div class="modal fade pass" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">تعديل اسعار</h3>
                                      </div>
                               
                                    <form action="update_pass.php" method="POST">
                                
                                    
                                      <div class="input-group">
                                        <span class="input-group-addon">الباسورد الجديد</span>
                                        <input type="text" class="form-control" name="new_pass" placeholder="ادخل الباسورد " required  autofocus="true">
                                      </div>
                                    
                                         <div class="form-group">
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل انت متاكد من تعديل الباسورد ؟؟')">تعديل الباسورد</button>
                                              </div>
                                         </div>                                
                                    </form>                                  
                                  
                                  </div>
                              </div>
                            </div>
                    </div>
                </div>
                <!--------------------------------------end pass------------------------------------------------->
                
                
                
                <!-------------------------------------- BACKUP------------------------------------------------->
                
            <div class="col-lg-4 col-sm-4 col-xs-12">
                    <div class="box6">

                                    <form action="BACKUP.php" method="POST">

                        <button type="submit" class="btn btn-danger" >BACKUP</button>
                                        
                                    </form>


                     </div>
                </div>
                <!--------------------------------------  BACKUP ------------------------------------------------->
                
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