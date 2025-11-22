<?php
include './public/header.php';
$produits = getProduits();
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
    <h1>Gestion Produits</h1>
    <a href="./ajouterProduits.php" class="btn btn-block btn-primary">Ajouter Produit</a>
    <table class="table table-dark">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Image</th>
                <th scope="col">Nom</th>
                <th scope="col">Prix</th>
                <th scope="col">Quantités</th>
                <th scope="col">Description</th>
                <th scope="col" class="bg-transparent">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $produit) {?>
                <tr>
                    <th scope="row"><?php echo $produit['id']?></th>
                    <th scope="row"> <img src="<?php echo $produit['chemin']?>"width="100px" height="100px" alt="Image"></th>
                    <td><?php echo $produit['nom']?></td>
                    <td><?php echo $produit['prix']?></td>
                    <td><?php echo $produit['quantites']?></td>
                    <td><?php echo $produit['description']?></td>
                    <td class="row bg-transparent">
                        <div class="col-4 m-2">
                            <a href=<?php echo "modifierProduit.php?id=".$produit['id']?> class="btn btn-success">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </div>
                        <div class="col-4 m-2">
                            <a href=<?php echo "supprimerProduits.php?id=".$produit['id']?> class="btn btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php }  ?>
        </tbody>
    </table>
</section>

<?php
include "./public/footer.php";
?>

</body>
</html>
