<?php
try{
    $pdo=new PDO('mysql:host=localhost;dbname=restaurantt','root','');
}catch(Exception $e){
    echo "ERREUR:".$e->getMessage();
}
?>