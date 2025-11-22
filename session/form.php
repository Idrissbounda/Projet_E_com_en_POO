<?php
session_start();
if (isset($_POST['envoyer'])) {
   $la_date = $_POST['la_date'];
   $_SESSION['la_date'] = $la_date;
   
   header('Location: ./resultat.php');
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire session</title>
</head>
<body>
    <form method="post">

        <input type="date" name="la_date">
        <input type="submit" value="Envoyer" name="envoyer">

    </form>
</body>
</html>