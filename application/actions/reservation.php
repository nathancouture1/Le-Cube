<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/billet.php';

estConnecteOuRedirection('index.php');

$idRepresentation = $_GET['idRepresentation'];
$idUtilisateur = $_SESSION['idUtilisateur'];

$billet = obtenirBillet($idRepresentation, $idUtilisateur);

if($billet == false){
    creerBillet($idRepresentation, $idUtilisateur);
} else {
    annulerBillet($idRepresentation, $idUtilisateur);
}

redirect('billet', ['idRepresentation' => $idRepresentation]);
?>