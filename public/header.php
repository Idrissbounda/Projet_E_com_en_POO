<?php
include "./includes/fonction.php";
$nombreElementPanier=compterElementPanier();
?>

<header>
    <h1>Ma Cuisine</h1>
    <nav>
      <ul>
        <li><a href="index.php">Accueil</a></li> 
        <li><a href="Connexion.php">Connexion</a></li>
        <li><a href="Inscription.php">Inscription</a></li>
        <li><a href="gestion.php">Gestion</a></li> 
        <li><a href="Deconexion.php">Deconnexion</a></li>
        <li><a href="panier.php" class="btn btn-info">
           <i class="bi bi-cart4"><?php echo $nombreElementPanier; ?></i></a>
        </li>
      
      </ul>
    </nav>
  </header>
  <div id="banner">
       <h2>Bienvenue chez Ma Cuisine!</h2>
       <p>Le meilleur endroit pour trouver des produits alimentaires de qualité pour votre cuisine.</p>
 </div>
 