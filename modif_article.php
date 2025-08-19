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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Modification Article</title>
    <style>
        /* Corps de la page */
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
        /* fin nav */
        
        /* Conteneur centré */
        center {
            margin-top: 5%;
        }

        /* Titre centré */
        h1, h3 {
            color: #333;
        }

        h3 {
            margin-bottom: 10px;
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

        input[type="text"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        /* Boutons */
        input[type="submit"],
        input[type="reset"] {
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin: 10px 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"] {
            background-color: #835f3e;
            color: white;
        }

        input[type="submit"]:hover {
            background-color: white;
            color: #835f3e;
            border: 1px solid #835f3e;
        }

        input[type="reset"] {
            background-color: #7f1818cc;
            color: white;
        }

        input[type="reset"]:hover {
            background-color: white;
            color: #7f1818cc;
            border: 1px solid #7f1818cc;
        }
    </style>
</head>
<body>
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
    <center>
        <h3>Modification Article</h3>
        <form action="enregistrer_article.php" method="POST" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Nom</td>
                    <td><input type="text" name="nameArt" value="<?php echo $nameArt; ?>" required></td>
                </tr>
                <tr>
                    <td>Description</td>
                    <td><input type="text" name="descriptionArt" value="<?php echo $descriptionArt; ?>" required></td>
                </tr>
                <tr>
                    <td>Prix</td>
                    <td><input type="number" name="prix" value="<?php echo $prix; ?>" required></td>
                </tr>
                <tr>
                    <td>Catégorie</td>
                    <td><input type="text" name="id_categorie" value="<?php echo $id_categorie; ?>" required></td>
                </tr>
                <tr>
                    <td>Image actuelle</td>
                    <td><input type="url" name="image" value="<?php echo $image; ?>" require></td>
                </tr>
                <tr>
                    <td>Nouvelle Image</td>
                    <td><input type="url" name="image" value="<?php echo $image; ?>" require></td>
                </tr>
            </table>
            <input type="hidden" name="id_article" value="<?php echo $id_article; ?>">
            <input type="submit" value="Enregistrer" >
            <input type="reset" value="Annuler" onclick="window.location.href='listeArticle.php'">
        </form>
    </center>
</body>
</html>
