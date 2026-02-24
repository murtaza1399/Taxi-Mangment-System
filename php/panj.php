
<html>
<head>
<style>
<link rel="stylesheet" href="css/linearicons.css">
			<link rel="stylesheet" href="css/font-awesome.min.css">
			<link rel="stylesheet" href="css/bootstrap.css">
			<link rel="stylesheet" href="css/magnific-popup.css">
			<link rel="stylesheet" href="css/nice-select.css">							
			<link rel="stylesheet" href="css/animate.min.css">
			<link rel="stylesheet" href="css/jquery-ui.css">			
			<link rel="stylesheet" href="css/main.css">


table#one{
			
            width: 50%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }
th, td {
			text-align:center;
            padding: 12px;
            text-align: left;
			background-color:white;
            border-bottom: 1px solid #ddd;
			
        }
th {
            background-color: #39adeb;
            color: white;
			
        }


tr:hover {
            background-color: gainsboro;
        }
td:hover{
			background-color: gainsboro;
}
body{
	background: url(../img/zall.jpg);
	background-size: cover;
}
table#four{
			
            width: 80%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }
</style>
</head>
<body >
<div style="margin-left: 200px; margin-top: 150px;">
<?php
   if(isset($_POST['one'])){
	 ?>
<table id="one">
  <thead>
    <tr>
	<div id="me">
      <th>Name</th>
      <th>Email</th>
      <th>Phone Number</th>
      <th>First Distanition</th>
	  <th>Second Distanition</th>
	  <th>Resevation Date</th>
	  </div>
    </tr>
  </thead>
  <tbody>
 <?php
   
  include "secgf.php";
  $sql = "select * from uber where date(tarikh) = curdate();";
  $result = $conn->query($sql);
  if(!$result){
	  die("Invalid query");
	  
  }
  while($row=$result->fetch_assoc()){
	echo "
    <tr>
      <td>$row[uname]</td>
      <td>$row[uemail]</td>
	  <td>$row[unamber]</td>
      <td>$row[first_prov]</td>
	  <td>$row[sec_prove]</td>
	  <td>$row[tarikh]</td>

    </tr>
	</span

	";
	
  } 
     
  ?>
 
  </tbody>
</table>
  <?php }?>

</div>
 
<div style="margin-left: 200px; margin-top: 150px;">
<?php
   if(isset($_POST['twoo'])){
	 ?>
<table id="twoo">
  <thead>
    <tr>
	<div id="me">
      <th>Name</th>
      <th>Email</th>
      <th>Phone Number</th>
      <th>First Distanition</th>
	  <th>Second Distanition</th>
	  <th>Resevation Date</th>
	  </div>
    </tr>
  </thead>
  <tbody>
 <?php
   
  include "secgf.php";
  $sql = "select * from uber where date(tarikh) >= date_sub(curdate(), interval 7 day);";
  $result = $conn->query($sql);
  if(!$result){
	  die("Invalid query");
	  
  }
  while($row=$result->fetch_assoc()){
	echo "
    <tr>
      <th>$row[uname]</th>
      <td>$row[uemail]</td>
	  <td>$row[unamber]</td>
      <td>$row[first_prov]</td>
	  <td>$row[sec_prove]</td>
	  <td>$row[tarikh]</td>

    </tr>
	</span

	";
	
  } 
     
  ?>
 
  </tbody>
</table>


 <?php }?>
 

</div>
 
<div style="margin-left: 200px; margin-top: 150px;">
<?php
   if(isset($_POST['tree'])){
	 ?>
<table id="twoo">
  <thead>
    <tr>
	<div id="me">
      <th>Name</th>
      <th>Email</th>
      <th>Phone Number</th>
      <th>First Distanition</th>
	  <th>Second Distanition</th>
	  <th>Resevation Date</th>
	  </div>
    </tr>
  </thead>
  <tbody>
 <?php
   
  include "secgf.php";
  $sql = "select * from uber where date(tarikh) >= date_sub(curdate(), interval 1 month);";
  $result = $conn->query($sql);
  if(!$result){
	  die("Invalid query");
	  
  }
  while($row=$result->fetch_assoc()){
	echo "
    <tr>
      <td>$row[uname]</td>
      <td>$row[uemail]</td>
	  <td>$row[unamber]</td>
      <td>$row[first_prov]</td>
	  <td>$row[sec_prove]</td>
	  <td>$row[tarikh]</td>

    </tr>
	</span

	";
	
  } 
     
  ?>
 
  </tbody>
</table>


 <?php }?>
 
</div>

<div style="margin-left: 200px; margin-top: 150px;">
<?php
   if(isset($_POST['four'])){
	 ?>
<div style="">
<table id="four">
  <thead>
    <tr>
	<div id="me">
      <th>Name</th>
      <th>Email</th>
      <th>Subject</th>
      <th>Massege</th>
	  </div>
    </tr>
  </thead>
  <tbody>
 <?php
  include "secgf.php";
  $sql = "select * from massege";
  $result = $conn->query($sql);
  if(!$result){
	  die("Invalid query");
	  
  }
  while($row=$result->fetch_assoc()){
	echo "
    <tr>
      <td>$row[m_name]</td>
      <td>$row[m_email]</td>
	  <td>$row[m_subject]</td>
	  <td>$row[m_maessege]</td>

    </tr>
	</span>
	";
  }  
   
  ?>
 
  </tbody>
</table>
</div>
<?php }?>
</div>


</body>
</html>
