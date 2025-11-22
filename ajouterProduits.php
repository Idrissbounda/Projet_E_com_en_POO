<?php 
include './public/header.php';


// testIncludeFichier()
if (isset($_POST['enregistre'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    $quantites = $_POST['quantites'];
    
    if (empty($nom) || empty($prix) || empty($quantites)) {
        echo "Remplir tous les champs svp";
    } else {
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $image_name = $_FILES["image"]["name"];
            $image_tmp = $_FILES["image"]["tmp_name"];
            $image_destination = "image/" . basename($image_name); // Chemin de destination du fichier sur le serveur
        
            // Vérifier que le fichier est une image (facultatif mais recommandé)
            $image_type = strtolower(pathinfo($image_destination, PATHINFO_EXTENSION));
            if (!in_array($image_type, array("jpg", "jpeg", "png", "gif"))) {
                echo "Seules les images JPG, JPEG, PNG et GIF sont autorisées.";
                exit();
            }
            if (move_uploaded_file($image_tmp, $image_destination)) {
                ajouterProduitAvecImage($nom, $prix, $quantites, $image_tmp, $image_destination, $description);
            }
        }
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
    <h1>Ajout Produits</h1>
    <form method="post" enctype="multipart/form-data">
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
            <input type="submit" class="btn btn-primary" value="Enregistre Film" name="enregistre">
        </div>
    </form>
</section>

<?php
include "./public/footer.php";
?>

</body>
</html>
