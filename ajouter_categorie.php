<?php
require 'connexion.php';
@$nameCat=$_GET['nameCat'];
@$description=$_GET['description'];
try{
    $pdostat=$pdo->query("INSERT INTO categorie values(null,'".$nameCat."','".$description."')" );// null : generer par le sgbd:nump
    header('Location: listeCategorie.php');//ba3ed l'ajout automatique yezedou fi header :lezem narja3 lil liste de produit bch nel9a les produit eli tzedou
}catch(Exception $e){
    echo "ERREUR :". $e->getMessage();
}
?>