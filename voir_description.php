<?php
require 'connexion.php';

$id_article = $_GET['id_article'];
try {
    $pdostat = $pdo->query("SELECT * FROM article WHERE id_article='$id_article'");
    $ligne = $pdostat->fetch(PDO::FETCH_ASSOC);

    $nameArt = $ligne['nameArt'];
    $descriptionArt = $ligne['descriptionArt'];
    $prix = $ligne['prix'];
    $id_categorie = $ligne['id_categorie'];
    $image = $ligne['image'];
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Plat</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap');

            /* Styles généraux */
* {
    margin: 0px;
    padding: 0px;
    box-sizing: border-box;
}

html, body {
    background-color: #beb49528 !important;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: white;
}

.navbar .logo a img {
    width: 65px;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 30px;
    margin: 0;
    padding: 0;
}

.nav-links li a {
    color: #8b7039cd;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    padding: 10px 20px;
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.nav-links li a:hover {
    background-color: #a37e4a;
    color: #ffffff;
    transform: scale(1.05);
}

.navbar {
    transition: background-color 0.3s ease;
}

.navbar:hover {
    background-color: #ffffff9e;
}

@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .nav-links {
        flex-direction: column;
        width: 100%;
    }

    .nav-links li a {
        padding: 15px 25px;
        width: 100%;
        text-align: left;
    }
}


*{
    box-sizing: border-box;
    padding: 0;
    margin: 0;
    font-family: 'Open Sans', sans-serif;
}
body{
    line-height: 1.5;
}
.card-wrapper{
    max-width: 1100px;
    margin: 0 auto;
}
img{
    width: 100%;
    display: block;
}
.img-display{
    overflow: hidden;
}
.img-showcase{
    display: flex;
    width: 100%;
    transition: all 0.5s ease;
}
.img-showcase img{
    min-width: 100%;
}
.img-select{
    display: flex;
}
.img-item{
    margin: 0.3rem;
}
.img-item:nth-child(1),
.img-item:nth-child(2),
.img-item:nth-child(3){
    margin-right: 0;
}
.img-item:hover{
    opacity: 0.8;
}
.product-content{
    padding: 2rem 1rem;
}
.product-title{
    font-size: 3rem;
    text-transform: capitalize;
    font-weight: 700;
    position: relative;
    color: #12263a;
    margin: 1rem 0;
}
.product-title::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 4px;
    width: 80px;
    background: #12263a;
}


.product-rating{
    color: #ffc107;
}
.product-rating span{
    font-weight: 600;
    color: #252525;
}
.product-price{
    margin: 1rem 0;
    font-size: 1rem;
    font-weight: 700;
}
.product-price span{
    font-weight: 400;
}
.last-price span{
    color: #f64749;
    text-decoration: line-through;
}
.new-price span{
    color: #256eff;
}
.product-detail h2{
    text-transform: capitalize;
    color: #12263a;
    padding-bottom: 0.6rem;
}
.product-detail p{
    font-size: 0.9rem;
    padding: 0.3rem;
    opacity: 0.8;
}
.product-detail ul{
    margin: 1rem 0;
    font-size: 0.9rem;
}
.product-detail ul li{
    margin: 0;
    list-style: none;
    background: url(https://fadzrinmadu.github.io/hosted-assets/product-detail-page-design-with-image-slider-html-css-and-javascript/checked.png) left center no-repeat;
    background-size: 18px;
    padding-left: 1.7rem;
    margin: 0.4rem 0;
    font-weight: 600;
    opacity: 0.9;
}
.product-detail ul li span{
    font-weight: 400;
}
.purchase-info{
    margin: 1.5rem 0;
}
.purchase-info input,
.purchase-info .btn{
    border: 1.5px solid #ddd;
    border-radius: 25px;
    text-align: center;
    padding: 0.45rem 0.8rem;
    outline: 0;
    margin-right: 0.2rem;
    margin-bottom: 1rem;
}
.purchase-info input{
    width: 60px;
}
.purchase-info .btn{
    cursor: pointer;
    color: #fff;
}
.purchase-info .btn:first-of-type{
    background: #256eff;
}
.purchase-info .btn:last-of-type{
    background: #f64749;
}
.purchase-info .btn:hover{
    opacity: 0.9;
}
.social-links{
    display: flex;
    align-items: center;
}
.social-links a{
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    color: #000;
    border: 1px solid #000;
    margin: 0 0.2rem;
    border-radius: 50%;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.5s ease;
}
.social-links a:hover{
    background: #000;
    border-color: transparent;
    color: #fff;
}

@media screen and (min-width: 992px){
    .card{
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 1.5rem;
    }
    .card-wrapper{
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .product-imgs{
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .product-content{
        padding-top: 0;
    }
}

    </style>
<body>


    <nav class="navbar">
    <div class="logo">
        <a href="#"><img src="image/backimage.png" alt="Logo"></a>
    </div>
    <ul class="nav-links">

        <li><a href="Resturant.php">Accueil</a></li>
        <li><a href="Menuu.php">Menu</a></li>
        
        <?php if (isset($_SESSION["active_user"])): ?>
            <li><a href="Resturant.php">Welcome, <?php echo $_SESSION["active_user"]; ?></a></li>
            <!-- Show Logout if user is logged in -->
            <li><a href="logout.php">Déconnexion</a></li>
        <?php else: ?>
            <!-- Show Connexion if user is not logged in -->
            <li><a href="login.php">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>



    

<div class = "card-wrapper">
<div class="card">
    <!-- card left -->
    <div class="product-imgs">
        <div class="img-display">
            <div class="img-showcase">
                <img src="<?php echo $image; ?>" alt="<?php echo $nameArt; ?>">
                <img src="<?php echo $image; ?>" alt="<?php echo $nameArt; ?>">

            </div>
        </div>
    </div>

    <!-- card right -->
    <div class="product-content">
        <!-- Product Title -->
        <h2 class="product-title"><?php echo $nameArt; ?></h2>

        <!-- Product Price -->
        <div class="product-price">
            <p class="new-price">Price: <span><?php echo $prix; ?> (TND)</span></p>
        </div>

        <!-- Product Description -->
        <div class="product-detail">
            <h2>Description: </h2>
            <p><?php echo $descriptionArt; ?></p>
        </div>

        <!-- You can add more details here if needed -->
    </div>
</div>
</div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
