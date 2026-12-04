# Médiathèque IPNET - TP1 IT 231

Mini-projet de développement web réalisé dans le cadre de l'UE **IT 231 - Développement Web I** (Licence 2, Semestre 3, Année académique 2026-2027).

## Description du projet
Ce site web dynamique en PHP 8+ permet d'afficher et de filtrer le catalogue de livres de la médiathèque IPNET. Le projet s'appuie sur une structure modulaire sans base de données, où les données sont stockées dans un tableau associatif PHP.

## Fonctionnalités réalisées
- **Page d'accueil (`index.php`)** : Message de bienvenue et affichage dynamique des statistiques (nombre total de livres et de livres disponibles).
- **Page catalogue (`catalogue.php`)** : Présentation complète des livres sous forme de cartes avec affichage du nombre de livres affichés.
- **Filtrage par catégorie** : Filtrage dynamique via paramètre URL (`catalogue.php?categorie=...`), validation du paramètre et affichage d'un message adapté si la catégorie n'existe pas.
- **Page détail (`detail.php`)** : Affichage des informations détaillées d'un livre via son identifiant (`detail.php?id=...`) avec gestion des erreurs si l'ID est absent ou invalide.
- **Page À propos (`apropos.php`)** : Présentation de l'établissement avec affichage dynamique de la date et de l'heure du serveur.
- **Sécurité & Modularité** : Protection contre les XSS avec `htmlspecialchars()`, découpage propre avec `include`/`require` et fonctions métiers isolées dans `includes/fonctions.php`.

## Prérequis et Installation
1. Installer un environnement local supportant PHP 8+ (XAMPP, WAMP, MAMP ou PHP natif).
2. Placer le dossier `mediatheque-tp1` dans le répertoire web (`htdocs` ou `www`).
3. Démarrer le serveur local et accéder à l'application via votre navigateur :
   `http://localhost/mediatheque-tp1/index.php`