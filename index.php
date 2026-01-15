<?php
$hostname="localhost";
$username="root";
$password="";
$database="cobanga12";
$conn=mysqli_connect($hostname,$username,$password,$database);
if(!$conn){
	echo "connection failed" . mysqli_connect_error();
}else{
	echo "connection succesful";
}
?>
