<?php
	include "secgf.php";
	
	$conn = mysqli_connect("localhost", "root", "", "taxi");
	// Check connection
	if($conn === false){
		die("ERROR: Could not connect. " 
			. mysqli_connect_error());
	}
 
	$name =  $_REQUEST['uname'];


	$query = "delete from uber WHERE uname ='$name'";
	$query_run = mysqli_query($conn, $query);
	
	if($query_run){
		if(mysqli_query($conn, $query )){
			header("Location:gf.php");
	}
	}
?>