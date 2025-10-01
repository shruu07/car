<?php     
$servername="localhost";  
$username="root";  
$password="";  
$database="login page";

$con=mysqli_connect('localhost', 'root', '""', 'login page');   
if($conn)
{     
    echo "Connected";
}
else{
    echo "failed";
}


?>    