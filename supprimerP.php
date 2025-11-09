<?php
require 'db.php';
if(isset($_GET['idet'])){
    $stmt = $con->prepare("DELETE FROM produits WHERE Ref=?");
    $stmt->execute([$_GET['idet']]);
    header("Location: index.php");
}
?>
