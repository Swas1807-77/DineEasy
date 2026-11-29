<!DOCTYPE html>
<html>
<head>

<title>DineEasy | Search Results</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
   SEARCH HEADER
========================= */

.search-section{

    text-align:center;

    padding:55px 20px 30px;

}

.search-section h1{

    font-size:42px;

    margin-bottom:10px;

    color:#3b2a00;

}

.search-section h1 span{

    color:#ea580c;

}

.search-section p{

    color:#6b4f00;

    margin-bottom:28px;

}


/* =========================
   SEARCH BAR
========================= */

.search-form{

    width:80%;
    max-width:850px;

    margin:auto;

    background:white;

    padding:12px;

    border-radius:18px;

    display:flex;

    gap:10px;

    box-shadow:0 10px 25px rgba(0,0,0,.10);

}

.search-form input{

    flex:1;

    border:none;

    outline:none;

    padding:14px 18px;

    font-size:16px;

    color:#3b2a00;

    background:white;

}

.search-form button{

    border:none;

    padding:13px 25px;

    border-radius:13px;

    background:#ea580c;

    color:white;

    font-size:15px;

    cursor:pointer;

    transition:.3s;

}

.search-form button:hover{

    transform:scale(1.04);

}


/* =========================
   RESULTS SECTION
========================= */

.results-container{

    width:85%;

    max-width:1100px;

    margin:30px auto 70px;

}

.result-heading{

    font-size:25px;

    margin-bottom:25px;

    color:#3b2a00;

}

.result-heading span{

    color:#ea580c;

}


/* =========================
   RESTAURANT CARD
========================= */

.restaurant-card{

    background:white;

    border-radius:24px;

    padding:28px;

    margin-bottom:25px;

    box-shadow:0 10px 25px rgba(0,0,0,.09);

    transition:.3s;

    border:2px solid transparent;

}

.restaurant-card:hover{

    transform:translateY(-5px);

    border-color:#f3d28c;

    box-shadow:0 15px 30px rgba(0,0,0,.13);

}


/* Restaurant name */

.restaurant-card h2{

    font-size:26px;

    color:#7c2d12;

    margin-bottom:18px;

}


/* Information */

.restaurant-info{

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

.favinfo{

    background:lightpink;

    color:#6b4f00;

    padding:8px 13px;

    border-radius:20px;

    font-size:17px;

    border:1px solid #f3d28c;

}

.img_res img{
	width:621px;
	height:260px;
	object-fit:cover;
	border-radius:10px;
	display:block;
}

/* Description */

.description{

    color:#6b4f00;

    line-height:1.7;

    margin-bottom:22px;

    font-size:15px;

}


/* Buttons */

.card-buttons{

    display:flex;

    gap:12px;

}

.view-button{

    background:#ea580c;

    color:white;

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
   NO RESULTS
========================= */

.no-results{

    background:white;

    padding:50px 30px;

    text-align:center;

    border-radius:24px;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.no-results h2{

    font-size:26px;

    margin-bottom:10px;

    color:#3b2a00;

}

.no-results p{

    color:#6b4f00;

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

    .search-form{

        width:90%;

    }

    .results-container{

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

    .search-section h1{

        font-size:32px;

    }

    .search-form{

        flex-direction:column;

        padding:15px;

    }

    .search-form input{

        width:100%;

    }

    .search-form button{

        width:100%;

    }

}


/* =========================
   SIMPLE CARD ANIMATION
========================= */

.restaurant-card{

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
     SEARCH SECTION
========================= -->

<section class="search-section">

    <h1>
        Find Your <span>Restaurant</span> 🍽️
    </h1>

    <p>
        Search by restaurant, cuisine, location or ambience.
    </p>


    <form action="search.php" method="GET" class="search-form">

        <input
            type="text"
            name="query"
			id="query"
            value="<?php echo htmlspecialchars($_GET['query'] ?? ''); ?>"
            placeholder="Try Italian, Bengali, Park Street..."
            required
        >

        <button type="submit">
            Search 🔎
        </button>

    </form>

</section>



<!-- =========================
     RESULTS
========================= -->

<div class="results-container">

<?php

$con=mysqli_connect("localhost","root","","dineregistrationdata")or die("Unable to connect to the database");

$search = $_GET['query'] ?? '';


if($search != ""){


    $sql_query = "SELECT * FROM RESTAURANTS
                  WHERE RNAME LIKE '%$search%'
                  OR CUISINE LIKE '%$search%'
                  OR LOCATION LIKE '%$search%'
                  OR PRICE LIKE '%$search%'
                  OR RATING LIKE '%$search%'
                  OR VEGITARIAN LIKE '%$search%'
                  OR AMBIENCE LIKE '%$search%'
                  OR DESCRIPTION_H LIKE '%$search%'";


    $result = mysqli_query($con,$sql_query);


    if(mysqli_num_rows($result) > 0){

        echo "<h2 class='result-heading'>
              Restaurants found for 
              <span>\"" . htmlspecialchars($search) . "\"</span>
              </h2>";


        while($row = mysqli_fetch_assoc($result)){

?>


        <!-- =========================
             RESTAURANT CARD
        ========================= -->

        <div class="restaurant-card">


            <h2>

                🍴
                <?php echo htmlspecialchars($row['RNAME']); ?>

			<button class="favinfo" id="favinfo" onclick="addfav(this)" data-res_id="<?php echo $row['RID']; ?>">
                    ❤️
            </button>
			
			</h2>
			
            <div class="restaurant-info">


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
				
				
				
				<span class="img_res">
						<img src="<?php echo htmlspecialchars($row['IMAGE']); ?>" alt="Image not available">
				</span>


            </div>


            <p class="description">

                <?php echo htmlspecialchars($row['DESCRIPTION_H']); ?>

            </p>


            <div class="card-buttons">

                <a href="<?php echo htmlspecialchars($row['RESERVATION_LINK']); ?>" class="view-button" target="_blank">
                        View Details →
                </a>

            </div>


        </div>


<?php

        }

    }


    else{

?>

        <div class="no-results">

            <h2>
                No restaurants found 😕
            </h2>

            <p>
                Try searching for another cuisine, location,
                restaurant or ambience.
            </p>

        </div>

<?php

    }

}


else{

?>

        <div class="no-results">

            <h2>
                Start Your Search 🍽️
            </h2>

            <p>
                Enter a restaurant, cuisine or location above
                to discover restaurants.
            </p>

        </div>

<?php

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

/* 
   FAVORITES
 */

function openFavorites(){

    window.location.href = "favorites.php";

}

function addfav(button){
	alert("Favourite saved!");
	let res_id=button.dataset.res_id;
	let favdata= new FormData();
	favdata.append("res_id",res_id);
	
	fetch("save_favourite.php",{method:"POST",body:favdata});
}

</script>


</body>

</html>