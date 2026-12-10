<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/billet.php';
estAdminOuRedirection('index.php');
$idBillet = $_GET['idBillet'];
validerBillet($idBillet);
redirect('billet');
?>