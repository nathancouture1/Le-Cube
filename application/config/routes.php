<?php
require_once 'application/core/routing.php';

// Configuration des routes, c'est à dire l'association entre les pages demandées
// et le code php à exécuter

// Le premier paramètre indique le fichier php à exécuter. Par exemple,
// index correspond à pages/index.php


// Les paramètres suivants indiquent les éventuels valeurs attendues et si il s'agit de GET ou POST
// Le fichier php correspondant n'est lancé que si tous les paramètres
// existent. Les paramètres validés sont automatiquement convertis
// en variables php de même nom
// Seule l'existence des paramètres est testée, pas leur valeur (c'est donc à vous de le faire)


add_page('index');
add_page('programmation');
add_page('programmation#1');
add_page('programmation#2');
add_page('programmation#3');
add_page('connexion');
add_page('admin');
add_page('home');
add_page('agenda');
add_page('validation');
add_page('billet', ['idRepresentation' => GET]);
add_action('connexion');
add_action('deconnexion');
add_action('reservation');
add_action('annulation');

?>