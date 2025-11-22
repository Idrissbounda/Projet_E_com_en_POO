<?php

    $dbhost ="localhost";
    $dbuser="root";
    $dbpassword="";
    $dbname="ecommerce_Aliments";
    $port =3306;

    if (isset($_POST['envoyer'])) {
       
        // recuperer l' ensemble des valeurs de mon formulaire
        $nom =$_POST['nom'];
        $email =$_POST['email'];
        $telephone =$_POST['telephone'];
        $mot_de_passe =$_POST['password'];
        $c_mot_de_passe =$_POST['c-password'];
        if (!empty($nom) && !empty($email) && !empty($mot_de_passe) && !empty($c_mot_de_passe)) {
           if ($mot_de_passe === $c_mot_de_passe) {
            $conn = mysqli_connect($dbhost,$dbuser,$dbpassword,$dbname,$port);
            if (!$conn) {
                die("Echec de connexion a la database => ". mysqli_connect_error());
            }
            // ACtiver le niveau de protection vis avis des attaque par injection SQL

            $nom =mysqli_real_escape_string($conn,$nom);
            $email =mysqli_real_escape_string($conn,$email);
            $mot_de_passe =mysqli_real_escape_string($conn,$mot_de_passe);
            $telephone =mysqli_real_escape_string($conn,$telephone);

 
            $mot_de_passe = password_hash($mot_de_passe,PASSWORD_DEFAULT);
            $sql = "INSERT INTO Utilisateur(nom,telephone,email,mot_de_passe) 
            values(?,?,?,?)";
            //  de preparer ma requette sql
            $stmt = $conn->prepare($sql);
            // string (s) int(i)
            // activer le niveau de protection des attaques par injection SQL
            $stmt->bind_param("ssss",$nom,$telephone,$email,$mot_de_passe);

            // lancer ma requette 
           $estEnregistrer = $stmt->execute();
           if ($estEnregistrer) {
            echo "Utilisateur enregister";
           }
           else{
            echo "Une erreur est survenue";
           }
           }
        }
    }
    else{
        echo "Entrer les donnees au complet";
    }


?>
