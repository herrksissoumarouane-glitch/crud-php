<?php
try {
   $con = new PDO("mysql:host=localhost;port=3307;dbname=gestion_produits;charset=utf8", "phpuser", "pass1234");

    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion à la BD : " . $e->getMessage();
    exit;
}
?>
