
<?php
session_start(); 


if(isset($_POST['submit_row']))
{


    
    
       $_SESSION['last_id'] = $_POST['bill_id'];



        header('Location:home.php');

		


 }else 
{



        header('Location:home.php');



}


    

