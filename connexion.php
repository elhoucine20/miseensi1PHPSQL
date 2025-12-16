<?php

$sql=mysqli_connect('localhost','root','','users');

if(!isset($sql)){
    echo "aucun connexion ici";
}
    echo "connexion validé";

?>