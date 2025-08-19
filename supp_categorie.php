<?php
require 'connexion.php';
$id_categorie=$_GET["id_categorie"];
$q="delete from categorie where id_categorie='$id_categorie'";
try{
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdostat=$pdo->query($q);
    header('Location: listeCategorie.php');
    
}
catch(Exception $e){
    echo "ERREUR :". $e->getMessage();
}
?>
