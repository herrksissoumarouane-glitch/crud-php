<?php
require 'db.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $ref = $_POST['ref'];
    $lib = $_POST['lib'];
    $pri = $_POST['pri'];
    $dat = $_POST['dat'];
    $qua = $_POST['qua'];
    $catlib = $_POST['catlib'];
    $catdes = $_POST['catdes'];

    $stmt = $con->prepare("SELECT Id FROM Categorie WHERE Libelle=?");
    $stmt->execute([$catlib]);
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$cat){
        $con->prepare("INSERT INTO Categorie(Libelle, Description) VALUES(?,?)")->execute([$catlib,$catdes]);
        $catId = $con->lastInsertId();
    } else { 
        $catId = $cat['Id']; 
    }

    $imgName = null;
    if(isset($_FILES['img']) && $_FILES['img']['error']==0){
        $imgName = $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "images/".$imgName);
    }

    $stmt = $con->prepare("INSERT INTO produits(`Ref`, Libelle, `Prix unitaire`, `Date achat`, Quantite, Image, Id_Categorie) VALUES(?,?,?,?,?,?,?)");
    $stmt->execute([$ref,$lib,$pri,$dat,$qua,$imgName,$catId]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Produit</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-200 min-h-screen p-6">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4 rounded-xl shadow-md mb-8 flex justify-between items-center max-w-4xl mx-auto">
        <h1 class="text-xl font-bold">Gestion Produits</h1>
        <a href="index.php" class="bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg hover:bg-blue-100 transition">
            Accueil
        </a>
    </nav>

    <!-- Container -->
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-3xl font-bold text-blue-700 mb-6 text-center">Ajouter un Produit</h2>

        <form method="POST" enctype="multipart/form-data" class="space-y-5">

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Référence</label>
                <input type="text" name="ref" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Libellé</label>
                <input type="text" name="lib" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1 text-gray-700">Prix unitaire (€)</label>
                    <input type="text" name="pri" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-gray-700">Date d'achat</label>
                    <input type="date" name="dat" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Quantité</label>
                <input type="number" name="qua" min="1" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Catégorie</label>
                <input type="text" name="catlib" placeholder="Libellé de la catégorie" class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <textarea name="catdes" placeholder="Description de la catégorie" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Image du produit</label>
                <input type="file" name="img" class="block w-full text-sm text-gray-600">
            </div>

            <div class="text-center">
                <button type="submit" class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Ajouter le produit
                </button>
            </div>
        </form>
    </div>

</body>
</html>
