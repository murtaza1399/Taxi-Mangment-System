<?php

include "secgf.php";
include "update.php";

	$conn = mysqli_connect("localhost", "root", "", "taxi");
	// Check connection
	if($conn === false){
		die("ERROR: Could not connect. " 
			. mysqli_connect_error());
	}
 
	$get_name = $_POST["name"];
	$get_email = $_REQUEST["email"];
	$get_num = $_REQUEST["phone"];
	$get_pro = $_REQUEST["prov"];
	$get_mpro = $_REQUEST["secprov"];
	$get_time = $_REQUEST["datee"];

	$query = "UPDATE  uber SET name='$get_name', email='$get_email', phone='$get_num', prov='$get_pro', secprov='$get_mpro',datee='$get_time' WHERE name ='$get_name'";
	$query_run = mysqli_query($conn, $query);
	
	if($query_run){
		if(mysqli_query($conn, $query )){
	   header("Location:gf.php");
	}
	}
?>