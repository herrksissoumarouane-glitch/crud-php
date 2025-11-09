<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des Produits</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-blue-600 p-4 shadow-md flex justify-center space-x-8 text-white text-lg">
    <a href="ajouterP.php" class="hover:text-yellow-300 transition">Ajouter Produit</a>
  </nav>

  <div class="container mx-auto mt-10 p-4">
    <h1 class="text-3xl font-bold text-center mb-6 text-blue-700">Liste des Produits</h1>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-blue-600 text-white">
          <tr>
            <th class="py-3 px-4 text-left">Référence</th>
            <th class="py-3 px-4 text-left">Libellé</th>
            <th class="py-3 px-4 text-left">Prix unitaire</th>
            <th class="py-3 px-4 text-left">Date d'achat</th>
            <th class="py-3 px-4 text-left">Quantité</th>
            <th class="py-3 px-4 text-left">Image</th>
            <th class="py-3 px-4 text-left">Catégorie</th>
            <th class="py-3 px-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php
          $req = $con->prepare("SELECT p.*, c.Libelle as CatLibelle FROM produits p LEFT JOIN Categorie c ON p.Id_Categorie=c.Id");
          $req->execute();
          $tab = $req->fetchAll(PDO::FETCH_ASSOC);

          if(empty($tab)) {
              echo "<tr><td colspan='8' class='py-4 text-center text-gray-500'>Aucun enregistrement trouvé</td></tr>";
          } else {
              foreach($tab as $l){
                  $id = $l['Ref']; 
                  $imgSrc = $l['Image'] ? "images/{$l['Image']}" : "https://via.placeholder.com/80";
                  echo "
                  <tr class='hover:bg-gray-100 transition'>
                      <td class='py-3 px-4'>{$l['Ref']}</td>
                      <td class='py-3 px-4'>{$l['Libelle']}</td>
                      <td class='py-3 px-4'>{$l['Prix unitaire']} €</td>
                      <td class='py-3 px-4'>{$l['Date achat']}</td>
                      <td class='py-3 px-4'>{$l['Quantite']}</td>
                      <td class='py-3 px-4'>
                        <img src='{$imgSrc}' alt='Image produit' class='w-20 h-20 object-cover rounded'>
                      </td>
                      <td class='py-3 px-4'>{$l['CatLibelle']}</td>
                      <td class='py-3 px-4 text-center space-x-2'>
                        <a href='modifierP.php?idet=$id' class='text-green-600 hover:text-green-800 font-medium'>Modifier</a>
                        <a href='supprimerP.php?idet=$id' class='text-red-600 hover:text-red-800 font-medium'>Supprimer</a>
                      </td>
                  </tr>
                  ";
              }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
