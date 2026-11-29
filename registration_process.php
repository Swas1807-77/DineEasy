<html>
<head>
<title>registrationdataconnection</title>
<head>
<body>
<?php
$con=mysqli_connect("localhost","root","","dineregistrationdata")or die("Unable to connect to the database");

$name=$_POST["name"];
$email=$_POST["email"];
$password=$_POST["password"];

$query="INSERT INTO REGISTRATIONDATA (UNAME,UEMAIL,UPASSWORD) VALUES('$name','$email','$password')";
if(mysqli_query($con,$query)){
	header("Location:login.html");
}
else{
	header("Location:regi_again.php");
}
?>
</body>
</html>


