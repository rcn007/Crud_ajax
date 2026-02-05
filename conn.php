<?php
try{
    $conn=mysqli_connect('localhost','root','','db_php_etec');
    // echo "Connected successfully";
}
catch(Exception $th){
    echo $th->getMessage();
}
?>