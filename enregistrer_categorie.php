<?php
require'connexion.php';
if (isset($_GET['nameCat'])&& isset($_GET['description']) ){
    $id_categorie=$_GET['id_categorie'];
    $nameCat=$_GET['nameCat'];
    $description=$_GET['description'];
    $pdostat = $pdo->query("UPDATE categorie SET nameCat='$nameCat', description='$description' WHERE id_categorie=$id_categorie");
    header('Location: listeCategorie.php');
}
else{
    echo "tous les champs sont requis";
}
?>