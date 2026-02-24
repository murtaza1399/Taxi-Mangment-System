


<?php
// Include the database connection file
include "secgf.php";
$update = false;

// Get id from URL parameter

if(isset($_GET['name'])){
	$upname = $_GET['name'];
	$update = true;
// Select data associated with this particular id
$result = mysqli_query($conn, "SELECT * FROM uber WHERE uname = $upname") or die($conn->error());
		if(count(result)==1){
			$row = $result->fetch_array();
			$upname = $row['name'];
			
		}
// Fetch the next row of a result set as an associative array

}
?>
<html>
<head>	
	<title>Edit Data</title>
</head>

<body>
    <h2>Edit Data</h2>
    <p>
	    <a href="mail.php">Home</a>
    </p>
	
	<form  method="post" action="secupdate.php">
		<div class="from-group">
	
		<input class="form-control txt-field"  value="<?php echo $upname;?>" type="text" name="name" placeholder="Your name"  onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your name'">
		<input class="form-control txt-field"  value="<?php echo $upphone;?>" type="email" name="email" placeholder="Email address" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Email address'">
		<input class="form-control txt-field"  value="<?php echo $upphone;?>" type="tel" name="phone" placeholder="Phone number" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Phone number'">
		</div>								
		<div class="form-group">
		<div class="default-select" id="default-select">
		<select name="prov" value="<?php echo $upprov;?>">
		<option value="" disabled selected hidden>From Destination</option>
		<option>kabul</option>
		<option>panjshir</option>
		<option>herat</option>
		<option>mazar</option>
		<option>kapisa</option>
		<option>ghour</option>
		<option>qandahar</option>
		<option>baghlan</option>
		<option>khoust</option>
		<option>kounduz</option>
		<option>farah</option>
		</select>
		</div>
		</div>
		<div class="form-group">
						<div class="default-select" id="default-select2">
						<select name="secprov" value="<?php echo $upsecprov;?>">
						<option value="" disabled selected hidden>To Destination</option>
						<option>kabul</option>
						<option>panjshir</option>
						<option>herat</option>
						<option>mazar</option>
						<option>kapisa</option>
						<option>ghour</option>
						<option>qandahar</option>
						<option>baghlan</option>
						<option>khoust</option>
						<option>kounduz</option>
						<option>farah</option>
						</select>
		</div>
		</div>							    
		 <div class="form-group">
		<div class="input-group dates-wrap">                                              
		<input id="datepicker2" class="dates form-control"  value="<?php echo $updatee;?>" name="datee" placeholder="Date & time" type="text">                        
		<div class="input-group-prepend">
		<span  class="input-group-text"><span class="lnr lnr-calendar-full"></span></span>
		</div>											
		</div>
		</div>							    
		<div class="form-group" style="margin-right: 100px;">
		<?php if($update == true):
		?>
		
		<button class="btn btn-default btn-lg btn-block text-center text-uppercase">Update</button>
		<a  type="button" class="btn btn-default btn-lg btn-block text-center text-uppercase" href="secupdate.php">Cancel</a>
		<?php endif?>
		<button class="btn btn-default btn-lg btn-block text-center text-uppercase">Update</button>
		<a  type="button" class="btn btn-default btn-lg btn-block text-center text-uppercase" href="secupdate.php">Cancel</a>
		 </div>
		</form>
</body>
</html>
