<?php

 $h1=$_POST['fname'];
 $h2=$_POST['email'];
 $h3=$_POST['pass'];


    $ins="insert into register(name,email,password)
        values(
        '$h1','$h2','$h3')";

        $con=mysqli_connect("localhost","root","","bookstore");
        
        if (mysqli_query( $con,$ins))
     {   
         echo "اطلاعات با موفقیت ثبت شد"."</br>"; 
     }
     else
     {    
         echo "insert not done"."</br>";
     }


?>

