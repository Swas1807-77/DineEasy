<html>
<head>
<title>save_favourite</title>
</head>
<body>
<?php

session_start();

$con=mysqli_connect("localhost","root","","dineregistrationdata")or die("Unable to connect to the database");
$fid=$_POST['res_id'];
$username=$_SESSION['username'];

$query="INSERT INTO FAVDATA (FAVID,UNAME) VALUES('$fid','$username')";

if(mysqli_query($con,$query)){
	header("Location:favorites.php");
}
else{
	echo"<script>
            alert('Favourites not saved...X');
            window.location='homepage .php';
         </script>";
}
?>
</body>
</html>
