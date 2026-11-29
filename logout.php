<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DineEasy | Logged Out</title>
<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&displ
ay=swap" rel="stylesheet">
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#fff4c2;
color:#3b2a00;
min-height:100vh;
display:flex;
flex-direction:column;
} 
/* =========================
NAVBAR
========================= */

nav{
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:22px 7%;
background:#fff4c2;
} 

/* Logo */

.logo{
font-size:30px;
font-weight:800;
color:#d97706;
}

.logo span{
color:#7c2d12;
} 

/* =========================
LOGOUT SECTION
========================= */

.logout-section{flex:1;
display:flex;
justify-content:center;
align-items:center;
padding:50px 20px;
} 

/* Main card */

.logout-card{
width:90%;
max-width:600px;
background:white;
padding:50px 40px;
border-radius:30px;
text-align:center;
box-shadow:0 12px 30px rgba(0,0,0,.12);
}

/* Orange circle */

.logout-circle{
width:110px;
height:110px;
margin:0 auto 25px;
background:#ea580c;
border-radius:50%;display:flex;
justify-content:center;
align-items:center;
font-size:48px;
} 

/* Heading */

.logout-card h1{
font-size:35px;
color:#3b2a00;
margin-bottom:12px;
}

/* Message */

.logout-card p{
color:#6b4f00;
font-size:16px;
line-height:1.6;
margin-bottom:30px;
}

/* Buttons */
.button-container{
display:flex;justify-content:center;
gap:15px;
flex-wrap:wrap;
}

/* Login button */

.login-btn{
text-decoration:none;
background:#ea580c;
color:white;
padding:13px 28px;
border-radius:30px;
font-weight:500;
transition:.3s;
}

.login-btn:hover{
transform:scale(1.05);
}

/* Register button */

.register-btn{
text-decoration:none;
background:#fff4c2;color:#ea580c;
padding:13px 28px;
border-radius:30px;
font-weight:500;
border:2px solid #ea580c;
transition:.3s;
}

.register-btn:hover{
background:#ea580c;
color:white;
} 

/* =========================
FOOTER
========================= */

footer{
text-align:center;
padding:30px 20px;
background:#fff4c2;
color:#6b4f00;
}

footer span{
color:#ea580c;
font-weight:600;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:600px){
.logout-card{
padding:40px 25px;
} 

.logout-card h1{
font-size:28px;
} 

.logout-circle{
width:90px;
height:90px;
font-size:40px;
}

}

</style>
</head>
<body>
<!-- =========================
LOGO
========================= -->
<nav>
<div class="logo">
🍴 Dine<span>Easy</span>
</div>
</nav>
<!-- =========================
LOGOUT MESSAGE
========================= -->
<section class="logout-section">
<div class="logout-card">
<div class="logout-circle">
👋
</div>
<h1>
You have been logged out!
</h1>
<p>
Thank you for using DineEasy.
We hope to see you again soon! 🍽
</p>
<div class="button-container"><a href="index.html" class="login-btn">
🍕✨ Back to Homepage
</a>
</div>
</div>
</section>
<!-- =========================
FOOTER
========================= -->
<footer>
<p>
DineEasy — Your next favourite restaurant is waiting
<span>🍕✨</span>
</p>
</footer>
</body>
</html>