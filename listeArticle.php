<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Articles</title>
    <style>
        /* Corps de la page avec fond clair */
        body {
    font-family: Arial, sans-serif;
    background-color: #beb49528; /* Fond plus clair pour une meilleure lisibilité */
    color: #333; /* Texte gris foncé */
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
/* Conteneur centré pour le contenu */
center {
    margin-top: 5%;
    display: block;
}

/* Titre centré */
h1 {
    color: #333;
    margin-bottom: 20px;
}

/* Tableau avec bordures et espacements */
table {
    width: 80%;
    margin-top: 20px;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Ombre plus douce */
}

th, td {
    border-radius: 5px;
    border: 1px solid #ddd;
    text-align: left;
    padding: 12px 15px; /* Plus d'espace pour aérer le contenu */
}

/* En-têtes de tableau avec fond bleu-gris */
th {
    background-color: #b2a79c; /* Bleu-vert */
    color: white;
}

/* Lignes paires du tableau avec fond gris clair */
tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Changement de couleur au survol des lignes */
tr:hover {
    background-color:#dbdbdb;
}

/* Liens avec couleur verte */
a {
    color: #3b7a57; /* Bleu-vert */
    text-decoration: none;
    padding: 8px 15px;
    border: 1px solid #3b7a57;
    border-radius: 5px;
    margin: 0 5px;
    transition: all 0.3s ease;
}

/* Changement de couleur au survol des liens */
a:hover {
    background-color: #3b7a57;
    color: white;
}

/* Style des boutons "Ajouter une catégorie" */
.btn {
    color: white;
    
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-block;
    margin-top: 20px; /* Espace au-dessus du bouton */
    text-align: center;
    width: 200px;
    background-color: #835f3e; /* Bleu vif */
}

.btn:hover {
    color:#835f3e;
    background-color: white; /* Bleu plus foncé au survol */
}

/* Bouton "Supprimer" */
.btn-s {
    color: white;
    background-color: #7f1818cc; /* Rouge vif */
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
    display:flex;
}

.btn-s:hover {
    background-color:white;
    color: #7f1818cc;
    opacity: 0.8; /* Opacité réduite lors du survol */
}

/* Bouton "Modifier" */
.btn-m {
    color: white;
    background-color: #2a5a0569; /* Vert */
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
    display:flex;

}

.btn-m:hover {
    background-color: white;
    color: #28a745;
    opacity: 0.8;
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
        <h1>Liste des Articles</h1>
        <table>
            <tr>
                <th>Numéro</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Catégorie</th>
                <th>Image</th>
                <th style="margin-left: 150px;">Actions</th>
            </tr>
            <?php
            require 'connexion.php';
            try {
                $pdostat = $pdo->query("SELECT * FROM article");
                foreach ($pdostat as $ligne) {
                    echo "<tr>";
                    echo "<td>".$ligne['id_article']."</td>";
                    echo "<td>".$ligne['nameArt']."</td>";
                    echo "<td>".$ligne['descriptionArt']."</td>";
                    echo "<td>".$ligne['prix']."</td>";
                    echo "<td>".$ligne['id_categorie']."</td>";
                    echo "<td><img src='" . ($ligne['image']) . "' style='width:100px;'></td>";
                    echo "<td>
                        <a class='btn-s' href='supp_Article.php?id_article=".$ligne['id_article']."'>Supprimer</a>
                        <a class='btn-m' href='modif_Article.php?id_article=".$ligne['id_article']."'>Modifier</a>
                    </td>";
                    echo "</tr>";
                }
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
            }
            ?>
        </table>
        <a class="btn" href="article.php">Ajouter un article</a>
    </center>
</body>
</html>
