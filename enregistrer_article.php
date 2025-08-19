<?php
require 'connexion.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $id_article = $_POST['id_article'];
    $nameArt = $_POST['nameArt'];
    $descriptionArt = $_POST['descriptionArt'];
    $prix = $_POST['prix'];
    $id_categorie = $_POST['id_categorie'];
//     Nouvelle image téléchargée :

// Vérifie si un fichier a été sélectionné et téléchargé sans erreur.
// Sauvegarde l'image dans le dossier uploads/ et met à jour le chemin.
// Pas de nouvelle image :

// Si aucun fichier n'est fourni, garde l'image existante en récupérant son chemin depuis un champ caché du formulaire.
// But : Permettre de mettre à jour une image ou de conserver l'ancienne si aucune nouvelle n'est fournie.
    // Gérer l'image
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] === UPLOAD_ERR_OK) {
        // Si une nouvelle image a été téléchargée
        $image = 'uploads/' . basename($_FILES['new_image']['name']);
        move_uploaded_file($_FILES['new_image']['tmp_name'], $image);
    } else {
        // Sinon, garder l'ancienne image
        $image = $_POST['image'];
    }

    try {
        // Préparer la requête SQL pour mettre à jour l'article
        $sql = "UPDATE article SET nameArt = :nameArt, descriptionArt = :descriptionArt, prix = :prix, id_categorie = :id_categorie, image = :image WHERE id_article = :id_article";
        $pdostat = $pdo->prepare($sql);

        // Lier les paramètres
        $pdostat->bindParam(':nameArt', $nameArt);
        $pdostat->bindParam(':descriptionArt', $descriptionArt);
        $pdostat->bindParam(':prix', $prix);
        $pdostat->bindParam(':id_categorie', $id_categorie);
        $pdostat->bindParam(':image', $image);
        $pdostat->bindParam(':id_article', $id_article);

        // Exécuter la requête
        $pdostat->execute();

        // Rediriger après la mise à jour
        header('Location: listeArticle.php');
        exit();
    } catch (Exception $e) {
        // En cas d'erreur, afficher un message
        echo "Erreur : " . $e->getMessage();
    }
}
?>
