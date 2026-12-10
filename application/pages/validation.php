<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/billet.php';

estAdminOuRedirection('index.php');

$idBillet = $_GET['idBillet'];
$billet = obtenirBilletParId($idBillet);
echo $blade->run("validation", compact("billet"));
?>