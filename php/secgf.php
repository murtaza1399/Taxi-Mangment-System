<?php
	$servername = "localhost";
	$username = "root";
	$password = "";
	$db_name = "taxi";
	$conn= mysqli_connect($servername, $username,$password,$db_name);
	if($conn->connect_error){
		die("connection faild ".$conn->connect_error);
	}
	echo "";
?>