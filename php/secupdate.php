<?php
// Include the database connection file
 include "secgf.php";

if (isset($_POST['name'])) {
	// Escape special characters in a string for use in an SQL statement
	$upname = $_POST['name'];
	$upemail = $_POST['email'];
	$upphone = $_POST['phone'];
	$upprov =  $_POST['prov'];	
	$upsecprov = $_POST['secprov'];	
	$updatee = $_POST['datee'];	

$upname = "";
	
		// Update the database table
		$result = mysqli_query($conn, "UPDATE uber SET `name` = '$upname', `email` = '$upemail', `phone` = '$upphone', `prov` = '$upprov', `secprov` = '$upsecprov', `datee = '$updatee' WHERE `name` = $upname");
		
		// Display success message
		echo "<p><font color='green'>Data updated successfully!</p>";
		echo "<a href='gf.php'>View Result</a>";
	
}
