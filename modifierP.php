<?php
require 'db.php';
if(isset($_GET['idet'])){
    $idet = $_GET['idet'];
    $prod = $con->prepare("SELECT * FROM produits p LEFT JOIN Categorie c ON p.Id_Categorie=c.Id WHERE Ref=?");
    $prod->execute([$idet]);
    $p = $prod->fetch(PDO::FETCH_ASSOC);
}
if($_SERVER['REQUEST_METHOD']=="POST" && isset($idet)){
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
    } else { $catId = $cat['Id']; }

    $imgName = $p['Image'];
    if(isset($_FILES['img']) && $_FILES['img']['error']==0){
        $imgName = $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "images/".$imgName);
    }

    $stmt = $con->prepare("UPDATE produits SET Ref=?, Libelle=?, `Prix unitaire`=?, `Date achat`=?, Quantite=?, Image=?, Id_Categorie=? WHERE Ref=?");
    $stmt->execute([$ref,$lib,$pri,$dat,$qua,$imgName,$catId,$idet]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Produit</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-200 min-h-screen p-6">

    <!-- Navbar -->
    <nav class="bg-yellow-500 text-white p-4 rounded-xl shadow-md mb-8 flex justify-between items-center max-w-4xl mx-auto">
        <h1 class="text-xl font-bold">Gestion Produits</h1>
        <a href="index.php" class="bg-white text-yellow-600 font-semibold px-4 py-2 rounded-lg hover:bg-yellow-100 transition">
            Accueil
        </a>
    </nav>

    <!-- Form Container -->
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-3xl font-bold text-yellow-600 mb-6 text-center">Modifier le Produit</h2>

        <form method="POST" enctype="multipart/form-data" class="space-y-5">

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Référence</label>
                <input type="text" name="ref" value="<?= htmlspecialchars($p['Ref']) ?>" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Libellé</label>
                <input type="text" name="lib" value="<?= htmlspecialchars($p['Libelle']) ?>" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1 text-gray-700">Prix unitaire (€)</label>
                    <input type="text" name="pri" value="<?= htmlspecialchars($p['Prix unitaire']) ?>" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-gray-700">Date d'achat</label>
                    <input type="date" name="dat" value="<?= htmlspecialchars($p['Date achat']) ?>" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Quantité</label>
                <input type="number" name="qua" value="<?= htmlspecialchars($p['Quantite']) ?>" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Catégorie</label>
                <input type="text" name="catlib" value="<?= htmlspecialchars($p['Libelle']) ?>"
                    placeholder="Libellé de la catégorie"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-2 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <textarea name="catdes" placeholder="Description de la catégorie"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"><?= htmlspecialchars($p['Description']) ?></textarea>
            </div>

            <div>
                <label class="block font-semibold mb-1 text-gray-700">Image du produit</label>
                <input type="file" name="img" class="block w-full text-sm text-gray-600">
                <?php if($p['Image']): ?>
                    <img src="images/<?= htmlspecialchars($p['Image']) ?>" alt="Image produit"
                        class="w-24 h-24 object-cover rounded-lg mt-3 border border-gray-300 shadow-sm">
                <?php endif; ?>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-yellow-500 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-yellow-600 transition">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

</body>
</html>
