<?php
session_start();

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier']= array();
}


function testIncludeFichier(){
    echo "Je suis le fichier fonction se trouvant dans le dossier include/";
}

/**
 * Connecte a la base de donnee
 *
 * @return mysqli | false
 */
function connexionDB(){
    $dbhost ="localhost";
    $dbuser="root";
    $dbpassword="";
    $dbname="ecommerce_Aliments";
    $port =3306;

    $connexion = mysqli_connect($dbhost,$dbuser,$dbpassword,$dbname,$port);
    if (!$connexion) {
        die("Echec de connexion a la database => ". mysqli_connect_error());
    }
    return $connexion;
}



function inscription($email,$mot_de_passe,$nom,$c_mot_de_passe,$telephone){
    
    if (!empty($nom) && !empty($email) && !empty($mot_de_passe) && !empty($c_mot_de_passe)) {
        if ($mot_de_passe === $c_mot_de_passe) {

         $conn = connexionDB();
        
            // eviter les attaques par injection sql 
         $nom =mysqli_real_escape_string($conn,$nom);
         $email =mysqli_real_escape_string($conn,$email);
         $mot_de_passe =mysqli_real_escape_string($conn,$mot_de_passe);
         $telephone =mysqli_real_escape_string($conn,$telephone);


         $mot_de_passe = password_hash($mot_de_passe,PASSWORD_DEFAULT);
         $sql = "INSERT INTO Utilisateur(nom,telephone,email,mot_de_passe) values(?,?,?,?)";
         //  de preparer ma requette sql
         $stmt = $conn->prepare($sql);
         // string (s) int(i)
         // activer le niveau de protection des attaques par injection SQL
         $stmt->bind_param("ssss",$nom,$telephone,$email,$mot_de_passe);

       

         // lancer ma requette 
        $estEnregistrer = $stmt->execute();
        if ($estEnregistrer) {
         header('Location: ./connexion.php');
        }
        else{
         echo "Une erreur est survenue";
        }
    }
     }
}

function connexion($email,$mot_de_passe){
    
$conn = connexionDB();


$sql = 'Select * from utilisateur where email= ?';

$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$email);
$stmt->execute();
       
$resultat = $stmt->get_result();
if (mysqli_num_rows($resultat)>= 1) {
    $resultatUtilisateur = $resultat->fetch_assoc();
    $estUtilsateur = password_verify($mot_de_passe,$resultatUtilisateur["mot_de_passe"]);   
       if($estUtilsateur){
        $_SESSION['utilisateur'] = $resultatUtilisateur;
        return $resultat;
       }
       else{
        return false;
     }
       }
       else{
          return false;
       } 
}

function getProduits(){
    $conn = connexionDB();
    $sql = 'SELECT p.prix,p.id, p.quantites,p.description,i.chemin ,p.nom  FROM `aliments` p JOIN image i ON p.id =i.id_produit';
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultat = $stmt->get_result();
    $produits = array();
    foreach($resultat as $produit){
        $produits[] = $produit;
    }

    $stmt->close();
    $conn->close();
    return $produits;
}
function getProduitsById($id){
    $conn = connexionDB();
    $sql = 'SELECT p.prix,p.id, p.quantites,p.description,i.chemin,p.nom   FROM `aliments` p JOIN image i ON p.id =i.id_produit where p.id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $resultat = $stmt->get_result();
    $produit = $resultat->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $produit;
}


/**
 * Modifier de film 
 *
 * @param string $nom
 * @param double | float $prix
 * @param int $nombrePlace
 * @param datetime $datePassage
 * @param string $descrition
 * @return void
 */
function modifierProduits($nom, $prix, $quantites, $description = ""){
    $conn = connexionDB();

    $sql = "UPDATE Aliments SET nom=?, prix=?, quantites=?, description=?";
    $stmt = $conn->prepare($sql);
    // s = string, d = double | float, i = int, b = bool 
    $stmt->bind_param("sdis", $nom, $prix, $quantites, $description);
    
    $resultat = $stmt->execute();

    if ($resultat) {
        header('Location: ./gestion.php');
    } else {
        echo "Erreur lors de la modification du produits";
    }
    
    $stmt->close();
    $conn->close();
}


function supprimerProduits($id_produits){
    $conn = connexionDB();

    // Supprimer les enregistrements liés dans la table Image
    $sql_delete_image = "DELETE FROM Image WHERE id_produits = ?";
    $stmt_delete_image = $conn->prepare($sql_delete_image);
    $stmt_delete_image->bind_param("i", $id_produits);
    $stmt_delete_image->execute();
    $stmt_delete_image->close();

    // Supprimer l'enregistrement dans la table Aliments
    $sql_delete_produit = "DELETE FROM Aliments WHERE id = ?";
    $stmt_delete_produit = $conn->prepare($sql_delete_produit);
    $stmt_delete_produit->bind_param("i", $id_produit);
    $resultat = $stmt_delete_produit->execute();
    $stmt_delete_produit->close();

    if ($resultat) {
        header('Location: ./gestion.php');
    } else {
        echo "Erreur lors de la suppression du produit";
    }

    $conn->close();
}


function ajouterElementPanier($id,$quantites){
    $_SESSION['panier'][$id]=$quantites;
    header('Location: ./index.php');
}
function compterElementPanier(){
    $taille = count($_SESSION['panier']);
    return $taille;
}
function getProduitsBySession(){
    return $_SESSION['panier'];
}

function supprimerProduitsPanier($id) {
    unset($_SESSION['panier'][$id]);
    header('Location: ./panier.php');
}

function saveImage($id_produits, $image_destination){
    
        // Connexion à la base de données (à adapter avec vos informations de connexion)
       $conn= connexionDB();

            // Préparer la requête SQL avec une instruction préparée
     $sql = "INSERT INTO Image (id_produit,chemin) VALUES (?,?)";
     $stmt = $conn->prepare($sql);
    $stmt->bind_param("is",$id_produits ,$image_destination);

            // Exécuter la requête
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }

            // Fermer la déclaration préparée et la connexion
            $stmt->close();
            $conn->close();

    
}


function getIdByAllData($nom,$prix,){
    $conn = connexionDB();
    $sql = 'SELECT id from aliments where nom = ? and prix = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sd",$nom,$prix);
    $stmt->execute();
    $resultat = $stmt->get_result();
    $tab = $resultat->fetch_assoc();
    return $tab['id'];
}

function ajouterProduitAvecImage($nom, $prix, $quantites, $image_tmp, $image_destination, $description = ""){
    $resultatAjoutFilm = ajouterProduit($nom, $prix, $quantites, $description);
    if ($resultatAjoutFilm) {
        $id = getIdByAllData($nom, $prix, $quantites);
       
        if ($id) {
            $resultat = saveImage($id, $image_destination);
            if ($resultat) {
                header('Location: ./gestion.php');
            } else {
                echo "Une erreur est survenue";
            }
        }
    } else {
        echo "Une erreur est survenue";
    }
}

/**
 * Ajout de film 
 *
 * @param string $nom
 * @param double | float $prix
 * @param int $quantites
 * @param string $description
 * @return void
 */
function ajouterProduit($nom, $prix, $quantites, $description = ""){
    $conn = connexionDB();
/*
        nom varchar(50) not null,
        prix float not null,
        description varchar(255)
        quantites int,
*/
    $sql = "INSERT INTO Aliments(nom, prix, quantites, description)
    Values(?,?,?,?)";
    $stmt = $conn->prepare($sql);
    // s = string, d = double | float, i = int, b = bool 
    $stmt->bind_param("sdis",$nom, $prix, $quantites, $description);
    $resultat = $stmt->execute();

    if ($resultat) {
      return true;
    } else {
        return false;
    }
    $stmt->close();
    $conn->close;
    
}
function Deconexion(){
    session_unset();
    session_destroy();
    header('Location: ./index.php');
}


?>