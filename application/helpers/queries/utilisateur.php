<?php
require_once 'application/core/database.php';

/**
 * connecter
 *   essaie de connecter un utilisateur, ou de créer son compte
 *   en cas de succès, les informations suivantes sont placées dans
 *   la session :
 *   - email : email de l'utilisateur
 *   - admin : si l'utilisateur est indiqué comme admin dans la base
 *   - idUtilisateur : le id de l'utilisateur
 * paramètres
 *   email,
 *   mdp : comme dans la table utilisateur
 * résultat
 *   aucun (tout est dans la session)
 * 
 * Utilisation
 *   action connexion
 */
function connecter($email,$mdp){
    if (!existeUtilisateur($email)){
        creerUtilisateur($email, $mdp);
        $_SESSION['info'] = "Création de l'utilisateur $email";
    } 

    $utilisateur = obtenirUtilisateur($email, $mdp);

    if ($utilisateur){
        $_SESSION['email'] = $utilisateur['email'];
        $_SESSION['admin'] = $utilisateur['admin'];
        $_SESSION['idUtilisateur'] = $utilisateur['id'];
    } else {
         $_SESSION['info'] = "Echec de connexion de $email";
    }
}

/**
 * obtenirUtilisateur
 *   récupère (si elles existes) les informations d'un utilisateur
 * paramètres
 *   email,
 *   mdp : comme dans la table utilisateur
 * résultat
 *   la ligne de la table utilisateur, si elle existe
 */
function obtenirUtilisateur($email, $mdp){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ? AND mdp = SHA1(?)");
    $stmt->execute([$email, $mdp]);
    return $stmt->fetch();
}

/**
 * existeUtilisateur
 *   cherche dans la table utilisateur si on a déjà un email
 * Paramètre
 *   email : l'email à chercher
 * résultat
 *   la ligne si elle existe
 */
function existeUtilisateur($email){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
    }

/**
 * creerUtilisateur
 *   ajoute un nouvel utilisateur dans la base (inscription)
 * paramètres
 *   email,
 *   mdp : comme dans la table utilisateur
 * résultat
 *   aucun. On saura si ça a fonctionné en essayant de se connecter
 */
function creerUtilisateur($email, $mdp){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO utilisateur (email, mdp) VALUES (?, SHA1(?))");
    $stmt->execute([$email, $mdp]);
}

