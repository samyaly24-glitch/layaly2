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
        <h1>مرحبا بكم فى استديو ليالى الحلميه</h1>
            <div class="row">
                <!-------------------------------------- ايصال جديد------------------------------------------------->
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box1">
                       <a href="newreset.php">  <button type="button" class="btn btn-info" >ادخال ايصال</button> </a> 
                    </div>
                </div>
                
                
                <!-------------------------------------- ايصال فورى------------------------------------------------->
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                       <a href="newreset_fawry.php">  <button type="button" class="btn btn-info" >فورى </button> </a> 

                    </div>
                </div>
                
                <!--------------------------------------  ايصال فورى ------------------------------------------------->
                
                
                
                
                
                <!--------------------------------------    نقدى ------------------------------------------------->

            <div class="col-lg-4 col-sm-6 col-xs-12">
            
                
                
                    <div class="box5">


<div class="dropdown">
  <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown"> نقدى
  <span class="caret"></span></button>
  <ul class="dropdown-menu">
      
      
      
      
    <li>
            <!-- Trigger the modal with a button -->
            <a href="#"  data-toggle="modal" data-target="#myModal1">داخل نقدى</a>
    </li>
      
      
    <li>
            <!-- Trigger the modal with a button -->
            <a href="#"  data-toggle="modal" data-target="#myModal3">خارج نقدى</a>
    </li>      
      
    <li>
            <!-- Trigger the modal with a button -->
            <a href="#"  data-toggle="modal" data-target="#myModal2">دفع ايصال</a>
    </li>
      
      
      
      
      
      
  </ul>
</div>
                 
                        
                        
                    <!-- Modal 11111111111111 -->
                    <div id="myModal1" class="modal fade" role="dialog">
                      <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">داخل نقدى</h4>
                          </div>
                            
                         <form action="insert_moni.php" method="POST">

                          <div class="modal-body">
                                <span class="input-group-addon">المبلغ</span>
                                <input type="text" class="form-control" name="Cash_Moni" placeholder="ادخل المبلغ "  required>
                                <label for="comment">الوصف:</label>
                                <textarea class="form-control" rows="5" id="comment" name="description" required></textarea>                              
                            </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل ان متأكد؟؟')" >حفظ</button>
                          </div>
                            
                            </form>
                            
                        </div>

                      </div>
                    </div>
                        
                        
                    <!-- Modal 222222222222222 -->
                    <div id="myModal2" class="modal fade" role="dialog">
                        <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">دفع ايصال</h4>
                          </div>
                            
                         <form action="update_bill_money.php" method="POST">
                            
                          <div class="modal-body">
                                <span class="input-group-addon">ادخل رقم الايصال</span>
                                <input type="text" class="form-control" name="bill_id"  placeholder="ادخل رقم الايصال " autofocus="true" required>
                                <span class="input-group-addon">ادخل المبلغ </span>
                                <input type="text" class="form-control" name="cash"  placeholder="ادخل المبلغ " required>
                            </div>
                          <div class="modal-body">

                            </div>
                             
                             
                          <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button  type="submit" class="btn btn-primary" onclick="return confirm('هل انت متاكد من دفع المبلغ لهذا الايصال؟؟')"> دفع</button>
                          </div>
                             
                            </form>

                             
                        </div>
                            

                      </div>
                    </div>   
                        
                        
                    <!-- Modal 3333333333 -->
                    <div id="myModal3" class="modal fade" role="dialog">
                      <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">خارج نقدى</h4>
                          </div>
                            
                         <form action="insert_moni_out.php" method="POST">

                          <div class="modal-body">
                                <span class="input-group-addon">المبلغ</span>
                                <input type="text" class="form-control" name="Cash_Moni" placeholder="ادخل المبلغ " required>
                                <label for="comment">الوصف:</label>
                                <textarea class="form-control" rows="5" id="comment" name="description" required ></textarea>                              
                            </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" onclick="return confirm('هل ان متأكد؟؟')" >حفظ</button>
                          </div>
                            
                            </form>
                            
                        </div>

                      </div>
                    </div>
                        
                        
                        
                        
                     </div>
                </div>
                <!--------------------------------------   دخل نقدى ------------------------------------------------->

                <!-------------------------------------- البحث عن ايصال ------------------------------------------------->
                
                 <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box3">
                        
                        
                        <!-- Large modal -->
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target=".bs-example3-modal-lg">البحث عن ايصال</button>

                            <div class="modal fade bs-example3-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel"> البحث برقم الايصال</h3>
                                      </div>
                                    
                                    
                                    <form action="serch_bill.php" method="POST">
                                      <div class="input-group">
                                        <span class="input-group-addon">رقم الايصال</span>
                                        <input type="text" class="form-control" name="bill_id" placeholder="ادخل رقم الايصال " required >
                                      </div>
                                         <div class="form-group">                                             
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" name="submit_row" class="btn btn-primary">بحث</button>
                                              </div>
                                         </div> 
                                  </form>
                                    

                                    
                                    
                                  <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel"> البحث باسم العميل  </h3>
                                      </div>
                                    
                                    
                                    <form action="serch_bill_byname.php" method="POST">
                                      <div class="input-group">
                                        <span class="input-group-addon">اسم العميل</span>
                                        <input type="text" class="form-control" name="bill_id" placeholder="ادخل اسم العميل  " required >
                                      </div>
                                         <div class="form-group">                                             
                                              <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                                <button type="submit" name="submit_row" class="btn btn-primary">بحث</button>
                                              </div>
                                         </div> 
                                  </form>
                                    
                                    
                                    
                                    
                                  
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                
                
                <!-------------------------------------- جرد ------------------------------------------------->

                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box5">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target=".inventory">جرد</button>

                            <div class="modal fade inventory" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">جرد</h3>
                                      </div>

            <form action="inventory.php" method="POST">
                    
            <div class="form-group">
             <div class="input-group">
                <span class="input-group-addon"><span class="glyphicon glyphicon-lock"></span></span>
             <input type="password" name="password" class="form-control" placeholder="ادخل الباسورد" maxlength="15" required />
                </div>
            </div>

                                         <div class="form-group">                                             
                                              <div class="modal-footer">
                                                <button type="submit" class="btn btn-block btn-primary" name="btn-login">دخول</button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                              </div>
                                         </div>                                     
                </form>

                                  
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                <!-------------------------------------- اعدادات ------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box5">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target=".bs-example6-modal-lg">اعدادات</button>

                            <div class="modal fade bs-example6-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    
                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">اعدادات</h3>
                                      </div>

            <form action="edittype.php" method="POST">
                    
            <div class="form-group">
             <div class="input-group">
                <span class="input-group-addon"><span class="glyphicon glyphicon-lock"></span></span>
             <input type="password" name="password" class="form-control" placeholder="ادخل الباسورد" maxlength="15" required />
                </div>
            </div>

                                         <div class="form-group">                                             
                                              <div class="modal-footer">
                                                <button type="submit" class="btn btn-block btn-primary" name="btn-login">دخول</button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">اغلاق</button>
                                              </div>
                                         </div>                                     
                </form>

                                  
                                  </div>
                              </div>
                            </div>
                     </div>
                </div>
                <!-------------------------------------- نهايه الاعدادات ------------------------------------------------->
                
                
                


                
                

                <!--------------------------------------عرض ارقام صور يومى------------------------------------------------->
                
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="box2">
                        <!-- Large modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".inventory_day_num">ارقام صور اليوم</button>

                            <div class="modal fade inventory_day_num" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                              <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                  


                                      <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h3 class="modal-title" id="exampleModalLabel">ارقام صور اليوم</h3>
                                      </div>
                               
                                    <form action="inventory_day_num.php" method="POST">
                                        
                                        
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
                <!-------------------------------------عرض ارقام صور يومى--------------------------------------------------->
                
                
                
                
            </div>
        </div>
    </section>
    <!---- end  Table  ---->

    



    
    
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>