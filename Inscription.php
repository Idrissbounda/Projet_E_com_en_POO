<?php
    include "./public/header.php";


    if (isset($_POST['envoyer'])) {
       
        // recuperer l' ensemble des valeurs de mon formulaire
        $nom =$_POST['nom'];
        $email =$_POST['email'];
        $telephone =$_POST['telephone'];
        $mot_de_passe =$_POST['password'];
        $c_mot_de_passe =$_POST['c-password'];
        inscription($email,$mot_de_passe,$nom,$c_mot_de_passe,$telephone);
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
<h2>Inscription</h2>
        <form method="post">
           <div class="container">
              
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" id="nom" >
                </div>
               
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Courriel</label>
                    <input type="email" name="email" class="form-control" id="exampleInputEmail1">
                </div>
                <div class="mb-3">
                    <label for="telephone" class="form-label">Numero de telephone</label>
                    <input type="text" name="telephone" class="form-control" id="telephone" >
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Confirmer Mot de passe</label>
                    <input type="password" name="c-password" class="form-control" id="exampleInputPassword1">
                </div>
                <br>
                <div class="d-grid gap-2">
                    <button type="submit" name="envoyer" class="btn btn-primary">Inscription</button>
                </div>
           
           </div>
        </form>

<br>
<br>
<br>
<br>
<?php
include"./public/footer.php";
?>
</body>
</html>
