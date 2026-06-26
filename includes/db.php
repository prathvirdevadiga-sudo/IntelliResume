<?php
$host="localhost"; $user="root"; $password=""; $database="intelliresume_db";
$conn=mysqli_connect($host,$user,$password,$database);
if(!$conn) die("Connection failed: ".mysqli_connect_error());
mysqli_set_charset($conn,"utf8");
?>
