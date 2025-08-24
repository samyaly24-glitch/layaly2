
$(document).ready(function(){
"use strict";   
})

function add_row()
{
    
    
    
    
    
    
        var  myselect = document.getElementById("imgSelect1"); //سعر القطعه
        var  type = myselect.options[myselect.selectedIndex].text; //النوع          
        var  myinput  = document.getElementById("num1");       //العدد
        var  num2  = document.getElementById("num2");          //رقم الصوره
        
    
       
    
    if ( $rowno=$("#bill_table tr").length < 1){
    


 $("#bill_table ").append("<tr id='row"+1+"'><td><input type='button' value='DELETE' onclick=delete_row('"+1+"')></td><td><input type='text'   name='type[]' value="+type+"></td><td><input type='text'  name='price[]' value="+ myselect.value +"></td><td><input type='text'  name='num[]' value="+ myinput.value +" ></td><td><input type='text' id='total1'  name='total[]' class='countable' value="+ myinput.value * myselect.value +" ></td><td><textarea rows='2' cols='16'  name='imgnum[]'  required ></textarea></td></tr>");


    
}else{
    

 $rowno=$("#bill_table tr").length;
    
 $rowno=$rowno+1;
    
    
 $("#bill_table tr:last").after("<tr id='row"+$rowno+"'><td><input type='button' value='DELETE'  onclick=delete_row('"+$rowno+"')></td><td><input type='text'   name='type[]' value="+type+"></td><td><input type='text'  name='price[]' value="+ myselect.value +"></td><td><input type='text'  name='num[]' value="+ myinput.value +" ></td><td><input type='text' id='total"+$rowno+"' name='total[]' class='countable' value="+ myinput.value * myselect.value +" ></td><td><textarea rows='2' cols='16'  name='imgnum[]' required></textarea></td></tr>");
}
/////////////////////////////////////
var total=0;
$.each($(".countable"), function(){
    total=total+parseInt($(this).val());
    $("#total_cash").text(total);
})




////////////////////////////////////


}






function delete_row(rowno)
{
 
 var p=$("#total"+rowno).val();
 var total=$("#total_cash").text();
 var eq=total-p;
 $("#total_cash").text(eq);
 $('#row'+rowno).remove();
}


