
<?php include "./public/header.php"; 



$style ="bg-danger";

$message ="";
$isError = false;
$errors =[
   "emailPassord"=>"Email ou mot de passe incorrect",
   "connexion"=>"Erreur de connexion a la base de donnee",
   "donneeIncorect"=>"Entrez tous les champs svp"
];
if(isset($_POST['connexion'])){
    
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
       
    if (!empty($email) && !empty($mot_de_passe)) {
       $resultat = connexion($email,$mot_de_passe);
       if($resultat){
        $isError = true;
           $style = 'bg-success';
           $message = "Email et mot de passe correct";
           
           unset($_SESSION['utilisateur']['mot_de_passe']);
       }
       else{
        $isError = true;
        $message = $errors['emailPassord'];
       }
    }else{
        $isError = true;
        $message = $errors['donneeIncorect'];
    }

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
<h2>Connexion</h2>
<section>
           <form method="post" action="./index.php">
                <div class="container">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label">Mot de passe</label>
                        <input type="password" name="mot_de_passe" class="form-control" id="exampleFormControlInput2" placeholder="password">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput2" class="form-label">Confirme mot de passe</label>
                        <input type="password" name="confirme_mot_de_passe" class="form-control" id="exampleFormControlInput2" placeholder="Confirme password">
                    </div>
                    
                    <?php
                    if ($isError) {
                       echo "<div>
                       <label class=".$style.">".$message ."</label>
                   </div>";
                    }


                        ?>
                    <!-- <input type="submit" class="submit"> -->

                    <button type="submit" name="connexion" class="btn btn-primary">Connexion</button>
                </div>
            
            </form>



    </section>
<?php
include"./public/footer.php";
?>
</body>
</html>
