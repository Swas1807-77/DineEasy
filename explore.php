<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DineEasy | Explore</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fff4c2;
            color: #3b2a00;
            overflow-x: hidden;
        }

        /* ---------------- NAVBAR ---------------- */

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

        /* ---------------- PAGE HEADING ---------------- */

        .explore-heading {
            text-align: center;
            padding: 55px 20px 30px;
        }
		
		span{
			color: #ea580c;
		}
		
        .explore-heading h1 {
            font-size: 38px;
            color: #3b2a00;
            margin-bottom: 10px;
        }

        .explore-heading p {
            font-size: 16px;
            color: #6b4f1d;
        }

        /* ---------------- FILTER SECTION ---------------- */

        .filter-container {
            width: 90%;
            max-width: 1150px;
            margin: 0 auto 45px;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(124, 45, 18, 0.10);
        }

        .filter-title {
            font-size: 21px;
            font-weight: 600;
            color: #7c2d12;
            margin-bottom: 22px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #5c3b00;
        }

        .filter-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e8c98a;
            border-radius: 10px;
            background: #fffaf0;
            color: #3b2a00;
            font-size: 14px;
            outline: none;
            cursor: pointer;
        }

        .filter-group select:focus {
            border-color: #ea580c;
        }

        .filter-button-container {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 8px;
        }

        .apply-button {
            padding: 12px 32px;
            border: none;
            border-radius: 25px;
            background: #ea580c;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .apply-button:hover {
            background: #c2410c;
            transform: translateY(-2px);
        }

        .clear-button {
            margin-left: 10px;
            padding: 11px 25px;
            border: 1px solid #ea580c;
            border-radius: 25px;
            background: white;
            color: #ea580c;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .clear-button:hover {
            background: #fff4c2;
        }

        /* ---------------- RESTAURANT SECTION ---------------- */

        .restaurant-section {
            width: 90%;
            max-width: 1150px;
            margin: 0 auto 60px;
        }

        .restaurant-section h2 {
            color: #7c2d12;
            font-size: 24px;
            margin-bottom: 25px;
        }

        .restaurant-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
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
	width:250px;
	height:160px;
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

        /* ---------------- FOOTER ---------------- */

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

        /* ---------------- RESPONSIVE ---------------- */

        @media (max-width: 900px) {

            .filter-form {
                grid-template-columns: repeat(2, 1fr);
            }

            .restaurant-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            nav {
                padding: 18px 30px;
            }

        }

        @media (max-width: 600px) {

            nav {
                padding: 15px 20px;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a,
            .favourite-btn {
                font-size: 12px;
            }

            .explore-heading h1 {
                font-size: 30px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .restaurant-grid {
                grid-template-columns: 1fr;
            }

            .filter-container {
                padding: 22px;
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

    <!-- NAVBAR -->

    <nav>

        <div class="logo">
            🍴 Dine<span>Easy</span>
        </div>

        <div class="nav-links">

            <a href="homepage.php">Home</a>

            <a href="explore.php">Explore</a>

            <button class="favourite-btn" onclick="openFavorites()">
                ❤️ Favorites
            </button>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </nav>


    <!-- PAGE HEADING -->

    <section class="explore-heading">

        <h1><span>Explore</span> Restaurants 🍽️</h1>

        <p>
            Discover restaurants based on your taste and preferences.
        </p>

    </section>


    <!-- FILTER SECTION -->

    <section class="filter-container">

        <div class="filter-title">
            🔎 Find Your Perfect Restaurant
        </div>

        <form class="filter-form" method="GET" action="explore.php">

            <!-- Cuisine -->

            <div class="filter-group">

                <label for="cuisine">
                    Cuisine
                </label>

                <select id="cuisine" name="cuisine">

                    <option value="">
                        All Cuisines
                    </option>

                    <option value="Bengali">
                        Bengali
                    </option>

                    <option value="Italian">
                        Italian
                    </option>

                    <option value="Chinese">
                        Chinese
                    </option>

                    <option value="Cafe">
                        Cafe
                    </option>

                    <option value="South Indian">
                        South Indian
                    </option>

                    <option value="Tibetan">
                        Tibetan
                    </option>

                    <option value="Barbecue">
                        Barbecue
                    </option>

                    <option value="Pan-Asian,Chinese">
                        Pan-Asian,Chinese
                    </option>

                </select>

            </div>


            <!-- Location -->

            <div class="filter-group">

                <label for="location">
                    Location
                </label>

                <select id="location" name="location">

                    <option value="">
                        All Locations
                    </option>

                    <option value="Park Street">
                        Park Street
                    </option>

                    <option value="Salt Lake">
                        Salt Lake
                    </option>

                    <option value="Ballygunge">
                        Ballygunge
                    </option>

                    <option value="Kalighat">
                        Kalighat
                    </option>

                    <option value="Kolkata">
                        Kolkata
                    </option>

                </select>

            </div>


            <!-- Price -->

            <div class="filter-group">

                <label for="price">
                    Price Range
                </label>

                <select id="price" name="price">

                    <option value="">
                        Any Price
                    </option>

                    <option value="500">
                        Under ₹500
                    </option>

                    <option value="1000">
                        Under ₹1000
                    </option>

                    <option value="1500">
                        Under ₹1500
                    </option>

                    <option value="2000">
                        Under ₹2000
                    </option>

                </select>

            </div>


            <!-- Rating -->

            <div class="filter-group">

                <label for="rating">
                    Rating
                </label>

                <select id="rating" name="rating">

                    <option value="">
                        Any Rating
                    </option>

                    <option value="4.0">
                        ⭐ 4.0+
                    </option>

                    <option value="4.3">
                        ⭐ 4.3+
                    </option>

                    <option value="4.5">
                        ⭐ 4.5+
                    </option>

                    <option value="4.7">
                        ⭐ 4.7+
                    </option>

                </select>

            </div>


            <!-- Vegetarian -->

            <div class="filter-group">

                <label for="vegitarian">
                    Vegetarian
                </label>

                <select id="vegitarian" name="vegitarian">

                    <option value="">
                        Any
                    </option>

                    <option value="Veg">
                        Veg
                    </option>

                    <option value="Non Veg">
                        Non Veg
                    </option>

                </select>

            </div>


            <!-- Ambience -->

            <div class="filter-group">

                <label for="ambience">
                    Ambience
                </label>

                <select id="ambience" name="ambience">

                    <option value="">
                        Any Ambience
                    </option>

                    <option value="Casual">
                        Casual
                    </option>

                    <option value="Elegant">
                        Elegant
                    </option>

                    <option value="Traditional">
                        Traditional
                    </option>

                    <option value="Quiet">
                        Quiet
                    </option>

                    <option value="Family">
                        Family
                    </option>

                    <option value="Classic">
                        Classic
                    </option>

                </select>

            </div>


            <!-- Buttons -->

            <div class="filter-button-container">

                <button type="submit" class="apply-button">
                    Apply Filters 🔎
                </button>

                <button type="reset" class="clear-button">
                    Clear Filters
                </button>

            </div>

        </form>

    </section>

	
<?php

$con = mysqli_connect("localhost", "root", "", "dineregistrationdata")
       or die("Unable to connect to the database");

$cuisine = $_GET['cuisine'] ?? '';
$location = $_GET['location'] ?? '';
$price = $_GET['price'] ?? '';
$rating = $_GET['rating'] ?? '';
$vegitarian = $_GET['vegitarian'] ?? '';
$ambience = $_GET['ambience'] ?? '';


$sql_query = "SELECT * FROM RESTAURANTS";


if ($cuisine != "") {

    $sql_query = $sql_query . " WHERE CUISINE = '$cuisine'";

}


if ($location != "") {

    if (strpos($sql_query, "WHERE") == false) {

        $sql_query = $sql_query . " WHERE LOCATION = '$location'";

    }
    else {

        $sql_query = $sql_query . " AND LOCATION = '$location'";

    }

}


if ($price != "") {

    if (strpos($sql_query, "WHERE") == false) {

        $sql_query = $sql_query . " WHERE PRICE <= '$price'";

    }
    else {

        $sql_query = $sql_query . " AND PRICE <= '$price'";

    }

}


if ($rating != "") {

    if (strpos($sql_query, "WHERE") == false) {

        $sql_query = $sql_query . " WHERE RATING >= '$rating'";

    }
    else {

        $sql_query = $sql_query . " AND RATING >= '$rating'";

    }

}


if ($vegitarian != "") {

    if (strpos($sql_query, "WHERE") == false) {

        $sql_query = $sql_query . " WHERE VEGITARIAN = '$vegitarian'";

    }
    else {

        $sql_query = $sql_query . " AND VEGITARIAN = '$vegitarian'";

    }

}


if ($ambience != "") {

    if (strpos($sql_query, "WHERE") == false) {

        $sql_query = $sql_query . " WHERE AMBIENCE = '$ambience'";

    }
    else {

        $sql_query = $sql_query . " AND AMBIENCE = '$ambience'";

    }

}


$result = mysqli_query($con, $sql_query);

if (!$result) {

    die("Query failed: " . mysqli_error($con));

}

?>


<section class="restaurant-section">

    <h2>
        Restaurants Matching Your Preferences 🍽️
    </h2>

    <div class="restaurant-grid">

    <?php

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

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
                        💰 ₹<?php echo htmlspecialchars($row['PRICE']); ?>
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
				<form id="f1" name="f1" method="POST">
                <div class="card-buttons">

                    <a href="<?php echo htmlspecialchars($row['RESERVATION_LINK']); ?>" class="view-button" target="_blank">
                        View Details →
                    </a>

                </div>
				</form>
            </div>

    <?php

        }

    ?>

    <?php

    }
    else {

    ?>

        <div class="no-results">

            <h2>
                No restaurants found 😕
            </h2>

            <p>
                Try changing your filters and search again.
            </p>

        </div>

    <?php

    }

    ?>

    </div>

</section>



    <!-- FOOTER -->

    <footer>

        <p>
            DineEasy — Your next favourite restaurant is waiting
            <span>🍕✨</span>
        </p>

    </footer>

<script>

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