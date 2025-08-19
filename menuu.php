<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/fontawesome/css/all.css">

    <style>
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

/* Titre principal */
.titre {
    text-align: center;
    font-family: "Poppins", sans-serif;
    font-size: 36px;
    text-transform: uppercase;
    color: #d57e00;
    margin: 50px 0;
    letter-spacing: 2px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

/* Cards */
.card {
    border: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 10px;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

img.card-img-top {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 10px;
}

img.card-img-top:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    border: 3px solid #d57e00;
}

.card .btn-primary {
    background-color: #d57e00;
    border: none;
    color: #fff;
    font-weight: bold;
    padding: 10px 20px;
    border-radius: 25px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.card .btn-primary:hover {
    background-color: #a56000;
    transform: scale(1.1);
}

.favorite-icon {
    font-size: 1.5rem;
    color: rgb(213, 126, 0);
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 10px;
    transition: color 0.3s;
}

.favorite-icon:hover {
    color: rgb(233, 192, 136);
}

/* Footer */
footer {
    padding: 2rem 0;
    background-color: #212529;
    color: white;
    margin-top: 40px;
}

.footer-column {
    text-align: center;
}

.footer-column .footer-title {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    color: #fff;
}

.footer-column .nav-item span {
    color: gray;
}

.footer-column .nav-item a {
    color: #6c757d;
}

.footer-column .nav-item a:hover {
    color: #fec503;
    text-decoration: none;
}
h3 {
    font-size: 56px;
    text-align: center;
    padding: 7px;
    margin: 15px;
    text-transform: capitalize;
}

    </style>
</head>
<body>
<?php
session_start();
?>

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
    <div class="container"> 
        
    <div class="row">
    <?php
            require 'connexion.php';
            try {
                // Fetch all categories
                $catQuery = $pdo->query("SELECT * FROM categorie");
                $categories = $catQuery->fetchAll();
        
                // Loop through each category
                foreach ($categories as $category) {
                    echo '<div class="col-12 mt-5">
                            <h3>' . $category['nameCat'] . '</h3> <!-- Display category name -->
                            <div class="row">';
        
                    // Fetch articles for the current category
                    $pdostat = $pdo->prepare("SELECT * FROM article WHERE id_categorie = ?");
                    $pdostat->execute([$category['id_categorie']]);
        
                    // Loop through the articles of the current category
                    foreach ($pdostat as $ligne) {
                        echo '<div class="col-md-4 mt-3">
                                <div class="card" style="width: 18rem;">
                                    <img src="' . $ligne['image'] . '" class="card-img-top" alt="' . $ligne['nameArt'] . '">
                                    <div class="card-body">
                                        <h5 class="card-title">' . $ligne['nameArt'] . '</h5>

                                        <p><strong>Prix:</strong> ' . $ligne['prix'] . ' (TND)</p>
                                        <a href="voir_description.php?id_article=' . $ligne['id_article'] . '" class="btn btn-primary">Voir Plus</a>

                                        <i class="fas fa-heart favorite-icon"></i>
                                    </div>
                                </div>
                            </div>';
                    }
        
                    echo '</div></div>'; // Close the row for this category
                }
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
            }
            ?>
</div>
            
        <!-- <div class="titre mt-3 mb-3">NOTRE MENU</div>
        <div class="row">
            <?php
            $plats = [
                ["img/pasta.PNG", "Pasta", "Un délicieux plat de pâtes."],
                ["img/pasta al limone.PNG", "Pasta al Limone", "Un plat savoureux au citron."],
                ["img/plats.PNG", "Plats Traditionnels", "Une sélection de plats traditionnels."],
                ["img/humberger.PNG", "Hamburger", "Un burger classique."],
                ["img/autre plats.PNG", "Autres Plats", "D'autres plats à découvrir."],
                ["img/fruit mer.PNG", "Fruits de Mer", "Fruits de mer frais."]
            ];

            foreach ($plats as $plat) {
                echo '<div class="col-md-4 mt-3">
                        <div class="card" style="width: 18rem;">
                            <img src="' . $plat[0] . '" class="card-img-top" alt="' . $plat[1] . '">
                            <div class="card-body">
                                <h5 class="card-title">' . $plat[1] . '</h5>
                                <p class="card-text">' . $plat[2] . '</p>
                                <a href="voir_description.php" class="btn btn-primary">Voir Plus</a>
                                <i class="fas fa-heart favorite-icon"></i>
                            </div>
                        </div>
                      </div>';
            }
            ?>
        </div>

        <div class="titre mt-3 mb-3">NOS DESSERTS</div>
        <div class="row">
            <?php
            $desserts = [
                ["img/GATEAU.PNG", "Gâteau", "Un délicieux gâteau."],
                ["img/GLACES.PNG", "Glaces", "Des glaces rafraîchissantes."],
                ["img/glace vanille.PNG", "Glace Vanille", "Une glace à la vanille classique."]
            ];

            foreach ($desserts as $dessert) {
                echo '<div class="col-md-4 mt-3">
                        <div class="card" style="width: 18rem;">
                            <img src="' . $dessert[0] . '" class="card-img-top" alt="' . $dessert[1] . '">
                            <div class="card-body">
                                <h5 class="card-title">' . $dessert[1] . '</h5>
                                <p class="card-text">' . $dessert[2] . '</p>
                                <a href="voir_description.php" class="btn btn-primary">Voir Plus</a>
                                <i class="fas fa-heart favorite-icon"></i>
                            </div>
                        </div>
                      </div>';
            }
            ?>
        </div>

        <div class="titre mt-3 mb-3">NOS BOISSONS</div>
        <div class="row">
            <?php
            $boissons = [
                ["img/JUS.PNG", "Jus", "Jus de fruits frais."],
                ["img/café.PNG", "Café", "Un café chaud."],
                ["img/THé.PNG", "Thé", "Thé aromatique."]
            ];

            foreach ($boissons as $boisson) {
                echo '<div class="col-md-4 mt-3">
                        <div class="card" style="width: 18rem;">
                            <img src="' . $boisson[0] . '" class="card-img-top" alt="' . $boisson[1] . '">
                            <div class="card-body">
                                <h5 class="card-title">' . $boisson[1] . '</h5>
                                <p class="card-text">' . $boisson[2] . '</p>
                                <a href="voir_description.php" class="btn btn-primary">Voir Plus</a>
                                <i class="fas fa-heart favorite-icon"></i>
                            </div>
                        </div>
                      </div>';
            }
            ?>
        </div> -->



    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 footer-column">
                    <ul class="nav flex-column">
                        <li class="nav-item"><span class="footer-title">À propos</span></li>
                        <li class="nav-item"><a class="nav-link">Bienvenue dans notre restaurant !</a></li>
                    </ul>
                </div>
                <div class="col-md-4 footer-column">
                    <ul class="nav flex-column">
                        <li class="nav-item"><span class="footer-title">Société</span></li>
                        <li class="nav-item"><a href="Resturant.Bootstrap.html" class="nav-link">Accueil</a></li>
                    </ul>
                </div>
                <div class="col-md-4 footer-column">
                    <ul class="nav flex-column">
                        <li class="nav-item"><span class="footer-title">Contact</span></li>
                        <li class="nav-item"><span><i class="fas fa-phone"></i> +216 92 831 409</span></li>
                        <li class="nav-item"><a href="voir_description.php" class="nav-link"><i class="fas fa-envelope"></i> Email</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
