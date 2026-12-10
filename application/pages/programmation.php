<?php
require_once 'application/helpers/queries/representation.php';
require_once 'application/helpers/queries/billet.php';

$billets = [];
if(estConnecte()){
    $billets = listeBillets($_SESSION['idUtilisateur']);
}

echo $blade->run("programmation", compact("billets"));
