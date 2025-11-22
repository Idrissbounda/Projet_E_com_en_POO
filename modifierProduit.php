<?php
include './public/header.php';


if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    $quantites = $_POST['quantites'];
    
    if (empty($nom) || empty($prix) || empty($quantites)) {
        echo "Remplir tous les champs svp";
    } else {
        modifierProduits($nom, $prix, $quantites, $description);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Ma Cuisine - Vente de produits alimentaires</title>
  <link rel="stylesheet" href="./public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css?v=1.1">
    <link href="https://fonts.googleapis.com/css2?family=Sansita+Swashed&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>

<body>
    
<section>
    <h1>Modification du Produits</h1>
    <form method="post" >
    <div class="mb-3">
        <label for="image" class="form-label">Importer une image</label>
            <input type="file" name="image" class="form-control" id="image">
        </div>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du produit</label>
            <input type="text" name="nom" class="form-control" id="nom">
        </div>
        <div class="mb-3">
            <label for="prix" class="form-label">Prix du produit</label>
            <input type="number" name="prix" class="form-control" id="prix">
        </div>
        <div class="mb-3">
            <label for="quantites" class="form-label">Quantités</label>
            <input type="number" name="quantites" class="form-control" id="quantites">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="Modifier Produits" name="modifier">
        </div>
    </form>
</section>

<?php
include "./public/footer.php";
?>

</body>
</html>
