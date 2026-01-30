<?php
$host="localhost";
$user="root";
$pass="";
$db="pharmacy_db";

$conn=mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("فشل الاتصال بقاعدة البيانات");
}
?>