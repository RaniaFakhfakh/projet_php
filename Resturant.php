<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/fontawesome/css/all.css">
    <title>Restaurant Sultan Ahmet</title>
    <style>
        /* CSS intégré ici */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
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

        .navbar .logo img {
            width: 65px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .nav-links li a {
            color: #8b7039cd;
            text-decoration: none;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .nav-links li a:hover {
            background-color: #a37e4a;
            color: #fff;
            transform: scale(1.05);
        }

        /* Contenu principal */
        .content-items {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .content-items img {
            width: 100%;
            max-width: 900px;
            border-radius: 10px;
        }

        .contenu h2 {
            font-size: 3rem;
            color: #835f3e;
            text-align: center;
            margin: 20px 0;
        }

        .contenu h6 {
            font-size: 1.25rem;
            text-align: center;
            color: #555;
            margin-bottom: 30px;
        }

        /* Footer */
        footer {
            padding: 2rem 0;
            background-color: #212529;
            color: white;
        }

        .footer-column {
            text-align: center;
        }

        .footer-column .footer-title {
            font-size: 14px;
            font-weight: bold;
            color: #fff;
        }

        .footer-column a {
            color: gray;
        }

        .footer-column a:hover {
            color: var(--primary-orange);
        }

        .copyright {
            text-align: center;
            margin-top: 20px;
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
            <li><a href="Resturant.php">Bienvenue <?php echo $_SESSION["active_user"]; ?></a></li>
            <!-- Show Logout if user is logged in -->
            <li><a href="logout.php">Déconnexion</a></li>
        <?php else: ?>
            <!-- Show Connexion if user is not logged in -->
            <li><a href="login.php">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>

    <!-- Contenu principal -->
    <div class="content-items">
        <img src="img/sultanAhmet.png" alt="Image Restaurant">
        <div class="contenu">
            <h2>Sultan Ahmet</h2>
            <h6>Bienvenue dans notre restaurant ! Découvrez l'héritage de la cuisine turque, généreuse et savoureuse, qui caractérise nos plats.</h6>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 footer-column">
                    <span class="footer-title">À Propos</span>
                    <p>Bienvenue dans notre restaurant, héritage de la cuisine turque.</p>
                </div>
                <div class="col-md-4 footer-column">
                    <span class="footer-title">Liens</span>
                    <a href="Resturant.html">Accueil</a><br>
                    <a href="Menuu.php">Menu</a><br>
                    <a href="contact.html">Contact</a>
                </div>
                <div class="col-md-4 footer-column">
                    <span class="footer-title">Contact</span>
                    <p>Téléphone : +216 92 831 409</p>
                    <p>Email : Ahmetsultan@gmail.com</p>
                </div>
            </div>
            <div class="copyright">
                <p>Copyright &copy; 2023 Sultan Ahmet. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>
