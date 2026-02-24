<html>
<head>
<!--
<?php
	
	if(isset($_POST["m"])){
		if(move_uploaded_file($_FILES["uploud"]["tmp_name"],"uploud/".$_FILES["uploud"]["name"])){
			echo "the file successfully uplouded ";
		}else{
			echo"try agian";
		}
		
		$file_name = $_FILES["uploud"]["name"];
		$ex = PATHINFO($file_name, PATHINFO_EXTENSION);
		if($ex == "JPG" && $ex=="GIF"){
			if($_FILES["uploud"]["size"]>1* 1024 * 1024){
				echo"the pictur should be less then 1MB";
				
			}else{
				
			move_uploaded_file($_FILES["uploud"]["tmp_name"],"uploud/".$_FILES["uploud"]["name"]);
			echo "file uplouded";
			
		}}else{
			echo "only Picturs allow";
		}
	}
	
		
	
?>
-->
</head>
<body>
<form method="post" enctype="multipart/form-data">
<input type="file" name="uploud"><br>
<button type="submit">Send</button>
<input type="hidden" value="yes" name="m">
</form>
</body>
</html>