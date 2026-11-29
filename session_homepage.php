<html>
<head>
<title>session_homepage.php</title>
</head>
<body>

<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location:homepage.php");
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

