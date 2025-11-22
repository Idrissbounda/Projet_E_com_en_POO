<?php
include './public/header.php';

$produits =getProduitsBySession();
if(isset($_POST['modifier'])){
    $id = $_POST['id_produit'];
    $quantiteDemander = $_POST['quantiterDemander'];
    ajouterElementPanier($id,$quantiteDemander);
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Ma Cuisine - Vente de produits alimentaires</title>
  <link rel="stylesheet" href="./public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css?v=1.1">
    <link href="https://fonts.googleapis.com/css2?family=Sansita+Swashed&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<body>

<form method="post">
    <section>
        <h1>Panier</h1>
        <table class="table table-dark">
            <thead>
                <tr>
                <th scope="col"></th>
                <th scope="col">Nom</th>
                <th scope="col">Prix</th>
                <th scope="col">Quantités</th>
                <th scope="col">Quantité  demandé</th>
                <th scope="col">Description</th>
                <th scope="col" class="bg-transparent">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $idproduit=> $quantite) {
                    $produit = getProduitsById($idproduit);
                    ?>
    
                    
               
                <tr>
                <th scope="row"><input type="hidden" name="id_produit" value="<?php echo $produit['id']?>"></th>
                <td><?php echo $produit['nom']; ?></td>
                <td><?php echo $produit['prix']; ?></td>
                <td><?php echo $produit['quantites']; ?></td>
                <td><input type="number" min='1' max="<?php echo $film['quantites']?>" name="quantiterDemander" value="<?php echo $quantite?>"></td>
                <td><?php echo $produit['description']; ?></td>
                <td class="row bg-transparent">
                    <div class="col-4 m-2">
                        <button name="modifier" type="submit"  class="btn btn-success">
                        
                        <i class="bi bi-pencil-square"></i>
                        </button>
                    </div>
                    <div class="col-4 m-2">
                        <a href=<?php echo "supprimerProduitsPanier.php?id=".$produit['id']?> class="btn btn-danger">
                        <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </td>
                </tr>
                <?php  }  ?>
            </tbody>
        </table>
    </section>

</form>
<div id="paypal-payment-button"></div>

<?php
include "./public/footer.php";
?>
<script src="https://www.paypal.com/sdk/js?client-id=AUzmIvM5eLwu7Y4hrrdl0cZfMjQJNgrPihKmwplE6wNCjRax2okAqrKL7zlWqgQ-3Zz1ebVFxdvUG1Ho&currency=CAD"></script>
<script src="./public/paypal.js"></script>
</body>
</html>




















