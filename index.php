<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/fontawesome/css/all.css">
    <title>Admin Dashboard</title>
    <style>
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
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <a href="#"><img src="image/backimage.png" alt="Logo"></a>
        </div>
        <ul class="nav-links">
            <li><a href="index.php?page=index">Accueil</a></li>
            <li><a href="listeArticle.php?page=article">Articles</a></li>
            <li><a href="listeCategorie.php?page=categorie">Catégories</a></li>
            <li><a href="article.php?page=ajoutA">Ajouter Article</a></li>
            <li><a href="categorie.php?page=ajoutC">Ajouter Catégorie</a></li>
            <li><a href="logout.php">Déconnexion</a></li>
        </ul>
    </nav>

    <!-- Contenu principal -->
    <div class="content-items">
        <div class="contenu">
            <h2>Bienvenue, Administrateur</h2>
            <h6>Gérez vos articles, catégories et bien plus depuis cette interface intuitive.</h6>
        </div>
        <img src="img/sultanAhmet.png" alt="Image">
    </div>

    <!-- Gestion des pages -->
    <div class="container mt-4">
        <?php 
        $page = $_GET['page'] ?? 'index'; // Gestion de la page par défaut.
        
        switch ($page) {
            case 'index':
                include('home.php');
                break;
            case 'article':
                include('listeArticle.php');
                break;
            case 'categorie':
                include('listeCategorie.php');
                break;
            case 'ajoutA':
                include('ajouter_article.php');
                break;
            case 'ajoutC':
                include('ajouter_categorie.php');
                break;
            // case 'modifC':
            //     $Modif = $_GET['id_categorie'] ?? null; 
            //     include('modif_categorie.php');
            //     break;
            default:
                echo "<p class='text-center text-danger'>Page introuvable</p>";
        }
        ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 footer-column">
                    <span class="footer-title">À Propos</span>
                    <p>Bienvenue dans l'espace d'administration du restaurant Sultan Ahmet.</p>
                </div>
                <div class="col-md-4 footer-column">
                    <span class="footer-title">Liens</span>
                    <a href="index.php?page=index.php">Accueil</a><br>
                    <a href="listeArticle.php?page=article.php">Articles</a><br>
                    <a href="listeCategorie.php?page=categorie.php">Catégories</a>
                </div>
                <div class="col-md-4 footer-column">
                    <span class="footer-title">Contact</span>
                    <p>Téléphone : +216 92 831 409</p>
                    <p>Email : support@admin.com</p>
                </div>
            </div>
            <div class="copyright">
                <p>Copyright &copy; 2023 Sultan Ahmet. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>