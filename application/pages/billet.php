<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/billet.php';
require_once 'application/helpers/queries/representation.php';
require_once 'application/helpers/qrcode.php';
require_once 'application/helpers/queries/utilisateur.php';

estConnecteOuRedirection('index.php');
$idUtilisateur = $_SESSION['idUtilisateur'];
$idRepresentation = $_GET['idRepresentation'];
$email = $_SESSION['email'] ?? null;



$representation = obtenirRepresentation($idRepresentation);
$billet = obtenirBillet($idRepresentation, $idUtilisateur);
$billet = obtenirBilletParId($idBillet);
$qrcode = $billet ? QRCode('http://localhost/sae_theater-sujet/?page=validation&idBillet=' . $billet['id']) : null;

echo $blade->run("billet", compact("representation", "billet", "email", "qrcode"));
?>
