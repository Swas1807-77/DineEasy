<html>
<head>
<title>logindatachecking</title>
<head>
<body>
<?php
session_start();

$con=mysqli_connect("localhost","root","","dineregistrationdata")or die("Unable to connect to the database");

$username=$_POST["username"];
$password=$_POST["password"];

$query="SELECT * FROM REGISTRATIONDATA WHERE UNAME='$username' AND UPASSWORD='$password'";
$result=mysqli_query($con,$query);
if(mysqli_num_rows($result)>0){
	
	$_SESSION['username']=$username;
	header("Location:session_homepage.php");
	exit();
}
else{
    echo"<script>
            alert('Incorrect username or password');
            window.location='login.html';
         </script>";
}
?>
</body>
</html>