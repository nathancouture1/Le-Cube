<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/billet.php';
require_once 'application/helpers/queries/utilisateur.php';
estConnecteOuRedirection('index.php');
$idUtilisateur = $_SESSION['idUtilisateur'];
$billets = listeBillets($idUtilisateur);

echo $blade->run("home", ["billets" => $billets]);
?>