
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



table {
			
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
			height:450px;
			background-position: center;
			background-repeat: no-repeat;
			position:static;
}

a{
	background:rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(10px);
	margin-top: 30px;
	list-style: none;
	border: 1px solid rgba(255,255,255, 0.3);
	color: #fff;
	box-shadow: 0 4px 15px rgba(0,0,0, 1);
	font-size: 16px;
	outline: none;
	background-color: rgb(95, 178, 234);
	
}
</style>
</head>
<body>
<div style="margin-left: 150px; margin-top: 90px;">
<table>
  <thead>
    <tr>
	<div id="me">
      <th>Name</th>
      <th>Email</th>
      <th>Phone Number</th>
      <th>First Distanition</th>
	  <th>Second Distanition</th>
	  <th>Resevation Date</th>
	  <th>Update Delete</th>
	  </div>
    </tr>
  </thead>
  <tbody>
  <?php

  include "secgf.php";
  $sql = "select * from uber";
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
	  <td >
			<a href='update.php?uname=$row[uname]'>Edit</a>
			<a href='delete.php?uname=$row[uname]'>Delete</a>
	  </td>
    </tr>
	";
  }  
  
  ?>
  </tbody>
</table>
</div>

</body>
</html>
