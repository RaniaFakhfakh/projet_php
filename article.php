<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Article</title>
    <style>
        /* Corps de la page avec fond clair */
        body {
            font-family: Arial, sans-serif;
            background-color: #beb49528;
            color: #333;
            margin: 0;
            padding: 0;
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

        /* Conteneur centré */
        center {
            margin-top: 5%;
        }

        /* Titre centré */
        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        /* Tableau avec styles similaires */
        table {
            width: 50%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
        }

        th, td {
            border-radius: 5px;
            border: 1px solid #ddd;
            text-align: left;
            padding: 12px 15px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #dbdbdb;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        /* Boutons */
        input[type="submit"],
        input[type="reset"] {
            background-color: #835f3e;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin: 10px 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover,
        input[type="reset"]:hover {
            background-color: white;
            color: #835f3e;
            border: 1px solid #835f3e;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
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

    <!-- Formulaire d'ajout -->
    <center>
        <h1>Ajout Article</h1>
        <form action="ajouter_article.php" method="POST">
            <table>
                <tr>
                    <td>Nom</td>
                    <td><input name="nameArt" type="text" required></td>
                </tr>
                <tr>
                    <td>Description</td>
                    <td><input name="descriptionArt" type="text" required></td>
                </tr>
                <tr>
                    <td>Prix</td>
                    <td><input name="prix" type="number" step="0.01" required></td>
                </tr>
                <tr>
                    <td>Catégorie</td>
                    <td><input name="id_categorie" type="text" required></td>
                </tr>
                <tr>
                    <td>Image URL</td>
                    <td><input name="image" type="url" required></td>
                </tr>
            </table>
            <input type="submit" value="Ajouter">
            <input type="reset" value="Annuler">
        </form>
    </center>
</body>
</html>
