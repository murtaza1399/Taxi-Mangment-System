<html>
<head>
<?php
    if(isset($_POST["ok"])){
        $upload_file = "uploud/".$_FILES["upload"]["name"];
        if(file_exists($upload_file)){
             echo "File Exists ";
        }else{
            move_uploaded_file($_FILES["upload"]["tmp_name"],$upload_file);
            echo "file uploaded ";
        }
    }


    ?>
</head>
<body>
   
<form method="post" enctype="multipart/form-data">
    <input type="file" name="upload">
    <button type="button">submit</button>
    <input type="hidden" name="ok">
</from>
</body>
</html>