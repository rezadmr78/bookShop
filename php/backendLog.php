<?php
$t1=$_REQUEST['email'];
$t2=$_REQUEST['PassLogin'];
$con=mysqli_connect("localhost","root","","bookstore");
  

        $sql = "SELECT * FROM register WHERE email='$t1' AND password='$t2'";
        $result = $con->query($sql);
        if ($result->num_rows > 0) {
          echo "<p style='display:flex;
                          justify-content:center;  
          '>ورود شما موفقیت آمیز بود برای ورود به صفحه اصلی دکمه زیر را فشار دهید</p>
                <br>
                <a href='../index.html'><button style='
                background:green;
                display:flex;
                justify-content:center; 
                color: #fff;
                text-decoration: none;
                border: 2px solid transparent;
                font-weight: bold;
                padding: 13px 30px;
                transition: 0.4s;
                border-radius: 10px;

                '>ورود به صفحه اصلی</button></a>
          ";
        } else {
          echo "<div class='rainbow'><center style='margin-top:150px;font-size: 40px;'>   !!! هیچ کاربری با این اطلاعات یافت نشد </center></div>";
        }
      

$con->close();


?>