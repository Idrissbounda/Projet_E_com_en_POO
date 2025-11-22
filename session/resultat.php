<?php
session_start();

if(isset($_SESSION['la_date'])){
    echo $_SESSION['la_date'];
}else{
    echo "Session vide";
}

?>