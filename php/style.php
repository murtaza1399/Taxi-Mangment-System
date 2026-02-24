header{
	background: rgba(255, 255, 255, 0.7);
	backdrop-filter: blur(8px);
	z-index: 2;
	box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
header::after{
	content: "";
	position: absolute;
	bottom: -15px;
	left:0;
	right: 0;
	height: 15px;
	background: linear-gradient(to bottom, rgba(255, 255, 255, 0.5), transparent);
	z-index: 1;
	
}
img{
	
	width: 30px;
}

a{
	text-decoration:none;
}
ul{
	
	list-style: none;
	margin-left: 640px;
	text-decoration: none;
	
}
li{
	
	display: inline;
	padding-left: 50px;
	
}
.container{
	font-familyL Arial, sans-serif;
	background-color: rgb(98, 137, 190);
	height: 70px;
	filter: blur(0.4px);
	z-index: 1;
	width: 100%;
	
	font-size: 18px;
		
	
}
.pp{
margin-top: 120px;
font-size: 20px;

text-align: center;

}
body{
	margin:0;
	padding: 0;
	font-familyL Arial, sans-serif;
	
	
}
body::before{
	content: "";
	position: absolute;
	top: 30;
	left: 0;
	width: 100%;
	height: 95%;
	background-image: url(../img/g1.jpg);
	background-size: cover;
	background-position: centar;
	filter: blur(10px);
	z-index: -1;
}
.content{
	position: relative;
	z-index: 1;
	color: white;
	
}
.blur-background{
	position:absolute;
	top: 0;
	left: 0;
	width: 100%;
	filter: blur(10px);
	z-index: -1;
	
}