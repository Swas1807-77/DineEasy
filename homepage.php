<?php
session_start();
$username=$_SESSION['username'];
?>

<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DineEasy | Home</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* =========================
   BASIC RESET
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    background:#fff4c2;
    color:#3b2a00;
    overflow-x:hidden;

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

    position:relative;
    z-index:10;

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


/* Navigation links */

.nav-links{

    display:flex;
    align-items:center;
    gap:12px;

}

.nav-links a{

    text-decoration:none;
    color:#6b4f00;

    padding:10px 18px;

    border-radius:25px;

    transition:.3s;

}

.nav-links a:hover{

    background:white;
    color:#ea580c;

}


/* Favorite button */

.favourite-btn{

    background:white;

    color:#ea580c;

    padding:11px 20px;

    border:none;

    border-radius:25px;

    font-size:15px;

    cursor:pointer;

    transition:.3s;

}

.favourite-btn:hover{

    transform:scale(1.05);

}


/* Logout */

.logout-btn{

    background:#ea580c;

    color:white;

    text-decoration:none;

    padding:11px 22px;

    border-radius:25px;

    transition:.3s;

}

.logout-btn:hover{

    transform:scale(1.05);

}


/* =========================
   WELCOME SECTION
========================= */

.welcome{

    padding:55px 8% 20px;

    text-align:center;

}

.welcome h1{

    font-size:45px;

    line-height:1.2;

    margin-bottom:12px;

}

.welcome h1 span{

    color:#ea580c;

}

.welcome p{

    font-size:18px;

    color:#6b4f00;

}


/* =========================
   AI SEARCH BOX
========================= */

.search-section{

    width:80%;

    max-width:900px;

    margin:30px auto 50px;

}


/* Search box */

.search-box{

    background:white;

    padding:25px;

    border-radius:25px;

    box-shadow:0 12px 30px rgba(0,0,0,.12);

}


/* Heading */

.search-box h2{

    text-align:center;

    margin-bottom:8px;

    color:#3b2a00;

}

.search-box .subtext{

    text-align:center;

    color:#777;

    font-size:14px;

    margin-bottom:20px;

}


/* Text area */

textarea{

    width:100%;

    min-height:120px;

    resize:none;

    border:2px solid #f3d28c;

    border-radius:18px;

    padding:18px;

    outline:none;

    font-size:16px;

    color:#3b2a00;

    transition:.3s;

}

textarea:focus{

    border-color:#ea580c;

}


/* Search button */

.search-button{

    display:block;

    margin:18px auto 0;

    padding:14px 35px;

    border:none;

    border-radius:35px;

    background:#ea580c;

    color:white;

    font-size:16px;

    cursor:pointer;

    transition:.3s;

}

.search-button:hover{

    transform:scale(1.05);

}


/* =========================
   QUICK SEARCH
========================= */

.quick-section{

    padding:0 8% 60px;

    text-align:center;

}

.quick-section h2{

    font-size:30px;

    margin-bottom:10px;

}

.quick-section p{

    color:#6b4f00;

    margin-bottom:30px;

}


/* Menu */

.quick-menu{

    display:flex;

    justify-content:center;

    flex-wrap:wrap;

    gap:20px;

}


/* Individual menu */

.quick-card{

    width:170px;

    min-height:145px;

    background:white;

    border-radius:22px;

    padding:25px 15px;

    border:2px solid transparent;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

    cursor:pointer;

    transition:.3s;

}

.quick-card:hover{

    transform:translateY(-8px);

    border-color:#ea580c;

}

.quick-icon{

    font-size:38px;

    margin-bottom:10px;

}

.quick-card h3{

    font-size:17px;

    color:#3b2a00;

}


/* =========================
   EXAMPLE SEARCHES
========================= */

.examples{

    background:#fff8dc;

    padding:55px 8%;

    text-align:center;

}

.examples h2{

    font-size:30px;

    margin-bottom:30px;

}


.example-container{

    display:flex;

    justify-content:center;

    flex-wrap:wrap;

    gap:20px;

}


.example{

    width:280px;

    background:white;

    padding:22px;

    border-radius:20px;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

    text-align:left;

    color:#6b4f00;

    line-height:1.6;

    transition:.3s;

}

.example:hover{

    transform:translateY(-5px);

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

@media(max-width:900px){

    nav{

        padding:20px 5%;

    }

    .nav-links{

        gap:5px;

    }

    .nav-links a{

        padding:8px 10px;

    }

    .welcome h1{

        font-size:38px;

    }

    .search-section{

        width:90%;

    }

}


@media(max-width:650px){

    nav{

        flex-direction:column;

        gap:15px;

    }

    .nav-links{

        flex-wrap:wrap;

        justify-content:center;

    }

    .welcome{

        padding-top:35px;

    }

    .welcome h1{

        font-size:32px;

    }

    .welcome p{

        font-size:16px;

    }

    .quick-card{

        width:145px;

    }

}


/* =========================
   HIDDEN MESSAGE
========================= */

#message{

    text-align:center;

    margin-top:15px;

    color:#ea580c;

    font-weight:500;

}


</style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav>

    <div class="logo">
        🍴 Dine<span>Easy</span>
    </div>


    <div class="nav-links">

        <a href="homepage.php">
            Home
        </a>

        <a href="explore.php">
            Explore
        </a>

        <button class="favourite-btn" onclick="openFavorites()">
            ❤️ Favorites
        </button>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

</nav>



<!-- =========================
     WELCOME
========================= -->

<section class="welcome">

    <h1>
        Welcome, <span><?php echo htmlspecialchars($username); ?></span>! 👋
    </h1>

    <p>
        What are you craving today?
    </p>

</section>



<!-- =========================
     MAIN AI SEARCH
========================= -->

<section class="search-section">

    <div class="search-box">

        <h2>
            🍽️ Tell Us What You're Looking For
        </h2>

        <p class="subtext">
            Describe your perfect restaurant in your own words.
        </p>


        <form id="restaurantSearchForm" action="search.php" method="GET">

            <textarea
                name="query"
                id="searchQuery"
                placeholder="Search by Resturants name, Cuisine, Location, or keyword..."
                required></textarea>


            <button
                type="submit"
                class="search-button">

                Find My Restaurant 🔎

            </button>

        </form>


        <div id="message"></div>

    </div>

</section>



<!-- =========================
     QUICK OPTIONS
========================= -->

<section class="quick-section">

    <h2>
        Or Choose What You're In The Mood For
    </h2>

    <p>
        Start exploring with a quick choice.
    </p>


    <div class="quick-menu">


        <div class="quick-card"
             onclick="selectOption('Casual Lunch')">

            <div class="quick-icon">
                🍕
            </div>

            <h3>
                Casual Lunch
            </h3>

        </div>



        <div class="quick-card"
             onclick="selectOption('Date Night')">

            <div class="quick-icon">
                ❤️
            </div>

            <h3>
                Date Night
            </h3>

        </div>



        <div class="quick-card"
             onclick="selectOption('Family Dinner')">

            <div class="quick-icon">
                👨‍👩‍👧
            </div>

            <h3>
                Family Dinner
            </h3>

        </div>



        <div class="quick-card"
             onclick="selectOption('Birthday Celebration')">

            <div class="quick-icon">
                🎂
            </div>

            <h3>
                Birthday
            </h3>

        </div>



        <div class="quick-card"
             onclick="selectOption('Coffee and Work')">

            <div class="quick-icon">
                ☕
            </div>

            <h3>
                Coffee & Work
            </h3>

        </div>



        <div class="quick-card"
             onclick="selectOption('Friends Hangout')">

            <div class="quick-icon">
                🎉
            </div>

            <h3>
                Friends Hangout
            </h3>

        </div>


    </div>

</section>



<!-- =========================
     EXAMPLE REQUESTS
========================= -->

<section class="examples">

    <h2>
        💡 Try Asking DineEasy
    </h2>


    <div class="example-container">


        <div class="example">

            "I want a romantic Italian restaurant
            for two under ₹2000."

        </div>



        <div class="example">

            "Find a quiet café where I can
            work for a few hours."

        </div>



        <div class="example">

            "I need a family-friendly restaurant
            with vegetarian options."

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



<script>

/* =========================
   QUICK MENU
========================= */

function selectOption(option){

    let textarea = document.getElementById("searchQuery");

    textarea.value = option;

    textarea.focus();

}


/* =========================
   FAVORITES
========================= */

function openFavorites(){

    window.location.href = "favorites.php";

}

</script>


</body>

</html>
