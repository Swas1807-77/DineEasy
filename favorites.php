<?php
session_start();
$username=$_SESSION['username'];
?>

<html>
<head>
<title>DineEasy | Favorites</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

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

    color:white !important;

    text-decoration:none;

    padding:11px 22px !important;

    border-radius:25px;

    transition:.3s;

}

.logout-btn:hover{

    transform:scale(1.05);

}


/* =========================
   FAVORITES HEADER
========================= */

.favourite-section{

    text-align:center;

    padding:55px 20px 30px;

}

.favourite-section h1{

    font-size:42px;

    margin-bottom:10px;

    color:#3b2a00;

}

.favourite-section h1 span{

    color:#ea580c;

}

.favourite-section p{

    color:#6b4f00;

    margin-bottom:10px;

}


/* =========================
   FAVORITES CONTAINER
========================= */

.favourites-container{

    width:85%;

    max-width:1100px;

    margin:30px auto 70px;

}


/* =========================
   FAVORITE CARD
========================= */

.favorite-card{

    background:white;

    border-radius:24px;

    padding:25px;

    margin-bottom:25px;

    box-shadow:0 10px 25px rgba(0,0,0,.09);

    transition:.3s;

    border:2px solid transparent;

}

.favorite-card:hover{

    transform:translateY(-5px);

    border-color:#f3d28c;

    box-shadow:0 15px 30px rgba(0,0,0,.13);

}


/* =========================
   RESTAURANT IMAGE
========================= */

.favorite-image{

    width:100%;

    height:260px;

    object-fit:cover;

    border-radius:16px;

    display:block;

    margin-bottom:20px;

}


/* =========================
   RESTAURANT NAME
========================= */

.favorite-card h2{

    font-size:26px;

    color:#7c2d12;

    margin-bottom:15px;

}


/* =========================
   INFORMATION TAGS
========================= */

.favorite-info{

    display:flex;

    flex-wrap:wrap;

    gap:10px;

    margin-bottom:18px;

}

.info{

    background:#fff8dc;

    color:#6b4f00;

    padding:8px 13px;

    border-radius:20px;

    font-size:14px;

    border:1px solid #f3d28c;

}


/* =========================
   DESCRIPTION
========================= */

.description{

    color:#6b4f00;

    line-height:1.7;

    margin-bottom:22px;

    font-size:15px;

}


/* =========================
   CARD BUTTONS
========================= */

.card-buttons{

    display:flex;

    gap:12px;

}


/* View Details */

.view-button{

    display:inline-block;

    background:#ea580c;

    color:white;

    text-decoration:none;

    border:none;

    padding:11px 20px;

    border-radius:25px;

    cursor:pointer;

    font-size:14px;

    transition:.3s;

}

.view-button:hover{

    transform:scale(1.05);

}


/* =========================
   NO FAVORITES
========================= */

.no-favorites{

    background:white;

    padding:60px 30px;

    text-align:center;

    border-radius:24px;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.no-favorites .heart{

    font-size:55px;

    margin-bottom:15px;

}

.no-favorites h2{

    font-size:27px;

    margin-bottom:10px;

    color:#3b2a00;

}

.no-favorites p{

    color:#6b4f00;

    margin-bottom:22px;

}

.explore-button{

    display:inline-block;

    background:#ea580c;

    color:white;

    text-decoration:none;

    padding:11px 22px;

    border-radius:25px;

    transition:.3s;

}

.explore-button:hover{

    transform:scale(1.05);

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

    .favourites-container{

        width:90%;

    }

}


/* =========================
   MOBILE
========================= */

@media(max-width:650px){

    nav{

        flex-direction:column;

        gap:15px;

    }

    .nav-links{

        flex-wrap:wrap;

        justify-content:center;

    }

    .favourite-section h1{

        font-size:32px;

    }

    .favorite-image{

        height:210px;

    }

    .favorite-card h2{

        font-size:23px;

    }

}


/* =========================
   CARD ANIMATION
========================= */

.favorite-card{

    animation:cardAppear .5s ease;

}

@keyframes cardAppear{

    from{

        opacity:0;

        transform:translateY(20px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

</style>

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
     FAVORITES HEADER
========================= -->

<section class="favourite-section">

    <h1>

        Your <span>Favorite</span> Restaurants ❤️

    </h1>


    <p>

        All the restaurants you've saved in one place.

    </p>

</section>



<!-- =========================
     FAVORITES RESULTS
========================= -->

<div class="favourites-container">

<?php

$con=mysqli_connect("localhost","root","","dineregistrationdata")or die("Unable to connect to the database");

$query="SELECT * FROM RESTAURANTS JOIN FAVDATA ON RESTAURANTS.RID=FAVDATA.FAVID WHERE FAVDATA.UNAME='$username'";

$result=mysqli_query($con,$query);
if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){

?>

		<div class="favorite-card">

			<img
				class="favorite-image"
				src="<?php echo htmlspecialchars($row['IMAGE']); ?>"
				alt="Restaurant Image">


			<h2>

				🍴
				<?php echo htmlspecialchars($row['RNAME']); ?>

			</h2>


			<div class="favorite-info">

				<span class="info">

					🍽️
					<?php echo htmlspecialchars($row['CUISINE']); ?>

				</span>


				<span class="info">

					📍
					<?php echo htmlspecialchars($row['LOCATION']); ?>

				</span>


				<span class="info">

					⭐
					<?php echo htmlspecialchars($row['RATING']); ?>

				</span>


				<span class="info">

					💰 ₹
					<?php echo htmlspecialchars($row['PRICE']); ?>

				</span>


				<span class="info">

					🌿
					<?php echo htmlspecialchars($row['VEGITARIAN']); ?>

				</span>


				<span class="info">

					🕯️
					<?php echo htmlspecialchars($row['AMBIENCE']); ?>

				</span>

			</div>


			<p class="description">

				<?php echo htmlspecialchars($row['DESCRIPTION_H']); ?>

			</p>


			<div class="card-buttons">

				<a
					href="<?php echo htmlspecialchars($row['RESERVATION_LINK']); ?>"
					class="view-button"
					target="_blank">

					View Details →

				</a>

			</div>

		</div>
	<?php
		}
}
	?>
	
</div>

	



<!-- =========================
     FOOTER
========================= -->

<footer>

    <p>

        DineEasy — Your next favourite restaurant is waiting

        <span>

            🍕✨

        </span>

    </p>

</footer>



<script>

/* =========================
   FAVORITES
========================= */

function openFavorites(){

    window.location.href = "favorites.php";

}

</script>
</body>
</html>