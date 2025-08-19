<?php
require 'connexion.php';
$id_article=$_GET["id_article"];
$q="delete from article where id_article='$id_article'";
try{
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdostat=$pdo->query($q);
    header('Location: listeArticle.php');
    
}
catch(Exception $e){
    echo "ERREUR :". $e->getMessage();
}
?>