<?php
    include "./public/header.php";
    $produits=getProduits();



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
<section>
    <div id="products">
    <?php foreach ($produits as $key => $product) { ?>
        <div class="product">
            <img src="<?php echo $product['chemin']; ?>" alt="<?php echo $product['nom']; ?>">
            <h3><?php echo $product['nom']; ?></h3>
            <a href=<?php echo "produits.php?id=".$product['id']; ?> >
                        <button type="submit" class="btn btn-success">Voir produit</button>
                    </a>
        </div>
    <?php } ?>

    </div>
    
</section>

<?php
include "./public/footer.php";
?>
</body>
</html>




















