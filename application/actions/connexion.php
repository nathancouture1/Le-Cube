<?php
require_once 'application/helpers/queries/utilisateur.php';

$email = $_POST['email'];
$mdp = $_POST['mdp'];

$utilisateur = obtenirUtilisateur($email, $mdp);

if($utilisateur != false){
    $_SESSION['idUtilisateur'] = $utilisateur['id'];
    $_SESSION['admin'] = $utilisateur['admin'];
    $_SESSION['email'] = $utilisateur['email'];
    redirect('index');
} else {
    redirect('connexion');
}
?>