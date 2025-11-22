<?php
    
    include "./public/header.php"; 
    $id = $_GET['id'];
    $film = getFilmById($id);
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
       
       
       <h1><?php echo $produits['nom'];?></h1>
       <div>
           <img src="./medias/affiches/a-1-1634825410.jpg" alt="">
           <div class="info">
               <p><?php echo $produits['description'];?></p>
               <hr>
               <ul>
                   <li><span>Prix:</span><span><?php echo $produits['prix'];?>$</span></li>
                   <li><span>Quantite:</span><span><?php echo $produits['nombre_de_place'];?></span></li>
                   <li><span>Quantite Demander:</span><span>
                       <input name="quantiteDemander" type="number" min="1" max="<?php echo $produits['nombre_de_place'];?>">
                   </span></li>
                   <li><span>Date:</span><span> <?php echo $produits['date_passage'];?></span></li>
                   <li><span><button name="ajouterPanier" type="submit" class="btn btn-warning">Ajouter Panier</a> </span></li>
                   <li><span><a href="" class="btn btn-warning">Payer </a></span></li>
                  
                   
                  

               </ul>
           </div>
          
       </div>
      
   </section>


<?php
include"./public/footer.php";
?>
</body>
</html>
