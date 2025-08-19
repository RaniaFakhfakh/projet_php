<?php
require 'connexion.php';

// Récupérer les valeurs passées via POST

$nameArt = $_POST['nameArt'];
$descriptionArt = $_POST['descriptionArt'];
$prix = $_POST['prix'];
$id_categorie = $_POST['id_categorie'];
$image = $_POST['image']; // Variable pour l'image

try {
    // Préparer la requête SQL
    $sql = "INSERT INTO article VALUES (null, :nameArt, :descriptionArt, :prix, :id_categorie, :image)";
    $pdostat = $pdo->prepare($sql);

    // Lier les paramètres
    $pdostat->bindParam(':nameArt', $nameArt);
    $pdostat->bindParam(':descriptionArt', $descriptionArt);
    $pdostat->bindParam(':prix', $prix);
    $pdostat->bindParam(':id_categorie', $id_categorie);
    $pdostat->bindParam(':image', $image);

    // Exécuter la requête
    $pdostat->execute();

    // Rediriger vers la liste des articles après l'ajout
    header('Location: listeArticle.php');
} catch (Exception $e) {
    // En cas d'erreur, afficher un message
    echo "ERREUR :" . $e->getMessage();
}
//bindparm permet de faire // Associer la variable $nameArt au paramètre :nameArt 
?>
