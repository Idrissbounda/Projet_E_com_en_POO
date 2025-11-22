<?php
session_start();

if(isset($_POST['videz'])){
   session_destroy();
   header('Location: ./resultat.php');
}

?>

<form action="" method="post">
    <input type="submit" value="Vide Session" name="videz">
</form>