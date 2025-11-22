<?php
    include "./public/header.php";
    $id = $_GET['id'];  
    $produits = getProduitsById($id);
    if(isset($_POST['ajouterPanier'])){
        $quantiterDemander = $_POST['quantiteDemander'];
        ajouterElementPanier($id,$quantiterDemander);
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


<section>
    <form  method="post">
    <div>
       <h1><?php echo $produits['nom'];?></h1>

           <img src="<?php echo $produits['chemin'];?>" width="100px" height="100px"  alt="Image">
           <div class="info">
            <span id="aa">Description : </span><?php echo $produits['description'];?> <br>
            <span id="aa">prix : </span><span><?php echo $produits['prix'];?>$</span> <br>
            <span id="aa">quantite : </span><span><?php echo $produits['quantites'];?></span> <br>
            <span id="aa">Quantite Demander : </span><span>
                    <input name="quantiteDemander" type="number" min="1" max="<?php echo $film['quantites'];?>">
                </span>
               <ul>    
                   <li class="part">
                          <span><button name="ajouterPanier" type="submit" class="btn btn-warning">Ajouter Panier</a> </span>
                    </li>
                    <li class="part">
                        <span><a href="" class="btn btn-warning">Payer </a></span>
                    </li>
               </ul>
           </div>




    </form>


          
      
   </section>

<?php
include "./public/footer.php";
?>
</body>
</html>




















