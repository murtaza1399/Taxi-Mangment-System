
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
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
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #39adeb;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
		
    </style>
</head>
<body>

    <?php 
        $servername = "localhost"; 
        $username = "root"; 
        $password = ""; 
        $databasename = "taxi"; 

        // CREATE CONNECTION 
        $conn = mysqli_connect($servername, $username, $password, $databasename); 

        // GET CONNECTION ERRORS 
        if (!$conn) { 
            die("Connection failed: " . mysqli_connect_error()); 
        } 

        // SQL QUERY 
        $query = "SELECT * FROM `uber`;"; 
        // FETCHING DATA FROM DATABASE 
        $result = mysqli_query($conn, $query); 

        if (mysqli_num_rows($result) > 0) { 
            echo "<table>";
            echo "<tr><th>name</th><th>email</th><th>Number</th><th>First</th><th>Secpnd</th><th>Date</th></tr>";
            // OUTPUT DATA OF EACH ROW 
            while($row = mysqli_fetch_assoc($result)) { 
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["uname"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["uemail"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["unamber"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["first_prov"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["sec_prove"]) . "</td>";
				echo "<td>" . htmlspecialchars($row["tarikh"]) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else { 
            echo "0 results";
        } 

        $conn->close(); 
    ?>
	
	

</body>
</html>


