
<html>
<head>
<style>
button{
	background:rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(10px);
	margin-top: 30px;
	list-style: none;
	border: 1px solid rgba(255,255,255, 0.3);
	color: #fff;
	box-shadow: 0 4px 15px rgba(0,0,0, 1);
	font-size: 16px;
	outline: none;
	
}

a{
	text-decoration: none;
	color: #fff;

}
input{
	background:rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(10px);
	margin-top: 30px;
	list-style: none;
	border: 1px solid rgba(255,255,255, 0.3);
	color: #fff;
	box-shadow: 0 4px 15px rgba(0,0,0, 1);
	font-size: 16px;
	outline: none;
	
}
input:hover{
	border: 2px solid rgba(255, 255,255, 0.5);
}
div.list{
	background:rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(5px);
	border-radius: 15px;
	box-shadow: 0 4px 30px rgba(0,0,0, 1);
	text-align: center;
	
	width: 30%;
	margin-left: 430px;
	
	height: 300px;
}

h2{
	text-align: center;
	color:white;
	
}
div.font{
	color: #fff;
	box-shadow: 0 4px 15px rgba(0,0,0, 1);
	font-size: 16px;
	outline: none;
	margin-top: 100px;
	margin-left: 490px;
	width: 20%;
	background:rgba(255, 255, 255, 0.2);
	backdrop-filter: blur(5px);
	border-radius: 15px;
	box-shadow: 0 4px 30px rgba(0,0,0, 1);
}
body{
			background: url(../img/entop.jpg);
			background-size: cover;
			height:430px;
			background-position: center;
			background-repeat: no-repeat;
			position:static;
}
</style>
</head>
<body>
<div class="font">
<h2>The Repports </h2>
</div>
<div class="list">

<form method="post" action="panj.php" >

<input type="submit" name="one" value="Today Reports"><br>
<input type="submit" name="twoo" value="Weekley Reports"><br>
<input type="submit" name="tree" value="Mounthly Reports"><br>
<input type="submit" name="four" action="msg.php" value="Massege Reports"><br>

</form>
<div >

<button><a  href="gf.php" value="">Update/Delete<br></button>
</div>
</div>
</body>
</html>