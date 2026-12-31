# Le Cube

## À propos

Projet web développé avec le moteur de templates **Blade** (écosystème Laravel), conçu pour être exécuté localement (XAMPP, WAMP, MAMP) ou via un serveur PHP.

## Table des matières

- 🪧 [À propos](#à-propos)
- 📦 [Prérequis](#prérequis)
- 🚀 [Installation](#installation)
- 🛠️ [Utilisation](#utilisation)
- 🤝 [Contribution](#contribution)
- 🏗️ [Construit avec](#construit-avec)
- 📚 [Documentation](#documentation)
- 🏷️ [Gestion des versions](#gestion-des-versions)
- 📝 [Licence](#licence)

## Prérequis

- [PHP](https://www.php.net/docs.php) : exécute l'application (8.4 recommandé / en production).
- [Composer](https://getcomposer.org/doc/) : installe les dépendances PHP.
- [MySQL](https://dev.mysql.com/doc/) : base de données locale.
- [Git](https://git-scm.com/doc) : récupère et versionne le code.

## Installation

```bash
git clone [https://github.com/nathancouture1/Le-Cube](https://github.com/nathancouture1/Le-Cube)
cd Le-Cube
composer install
```

### Vérification des dépendances

```bash
composer audit
```

## Utilisation

Démarrer le serveur intégré PHP en local :

```bash
php -S 127.0.0.1:8000
```

*(Si le projet expose un dossier public de type `public/`, adaptez la racine du serveur web ou de votre VirtualHost XAMPP/WAMP/MAMP en conséquence, puis configurez la connexion MySQL.)*

## Contribution

### Créer une branche

```bash
git switch -c feature/ma-modification
```

### Enregistrer et envoyer les changements

```bash
git add .
git commit -m "Description de la modification"
git push -u origin feature/ma-modification
```

### Proposer la modification

Ouvrir une pull request vers `main` sur GitHub, puis la fusionner après vérification.

## Construit avec

### Langages & Frameworks

- [Blade](https://laravel.com/docs/blade) : moteur de templates PHP.

### Outils

#### CI

Aucun pipeline de tests automatisés n'est en place.

## Documentation

- [Blade](https://laravel.com/docs/blade)
- [Composer](https://getcomposer.org/doc/)
- [MySQL](https://dev.mysql.com/doc/)
- [Git](https://git-scm.com/doc) : récupère et versionne le code.

## Gestion des versions

Afin de maintenir un cycle de publication clair et de favoriser la rétrocompatibilité, la dénomination des versions suit la spécification décrite par la [Gestion sémantique de version](https://semver.org/lang/fr/).

Les versions disponibles et les journaux des changements sont accessibles depuis [la page des Releases](https://github.com/nathancouture1/Le-Cube/releases).

## Licence

Voir le fichier [LICENSE](./LICENSE.md) du dépôt.
