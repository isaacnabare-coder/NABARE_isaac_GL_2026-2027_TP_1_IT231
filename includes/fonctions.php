<?php
// includes/fonctions.php

/**
 * Retourne le nombre total de livres disponibles.
 */
function compterLivresDisponibles(array $livres): int {
    $compte = 0;
    foreach ($livres as $livre) {
        if (!empty($livre['disponible'])) {
            $compte++;
        }
    }
    return $compte;
}

/**
 * Filtre les livres par catégorie.
 */
function filtrerParCategorie(array $livres, string $categorie): array {
    if (trim($categorie) === '') {
        return $livres;
    }
    
    $resultat = [];
    foreach ($livres as $livre) {
        // Comparaison insensible à la casse
        if (strcasecmp($livre['categorie'], $categorie) === 0) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

/**
 * Trouve un livre par son identifiant unique (ID).
 */
function trouverLivreParId(array $livres, int $id): ?array {
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

/**
 * Génère le code HTML pour afficher un livre sous forme de carte.
 */
function afficherLivre(array $livre): string {
    $badgeClass = $livre['disponible'] ? 'badge-success' : 'badge-danger';
    $texteDispo = $livre['disponible'] ? 'Disponible' : 'Emprunté';
    
    $html = '<div class="card">';
    $html .= '<h3>' . htmlspecialchars($livre['titre']) . '</h3>';
    $html .= '<p><strong>Auteur :</strong> ' . htmlspecialchars($livre['auteur']) . '</p>';
    $html .= '<p><strong>Année :</strong> ' . (int)$livre['annee'] . '</p>';
    $html .= '<p><strong>Catégorie :</strong> ' . htmlspecialchars($livre['categorie']) . '</p>';
    $html .= '<p><strong>Prix :</strong> ' . htmlspecialchars($livre['prix']) . ' FCFA</p>';
    $html .= '<p><span class="badge ' . $badgeClass . '">' . $texteDispo . '</span></p>';
    $html .= '<a href="detail.php?id=' . (int)$livre['id'] . '" class="btn">Voir les détails</a>';
    $html .= '</div>';
    
    return $html;
}

/**
 * Récupère la liste unique de toutes les catégories disponibles.
 */
function obtenirCategories(array $livres): array {
    $categories = [];
    foreach ($livres as $livre) {
        if (!in_array($livre['categorie'], $categories)) {
            $categories[] = $livre['categorie'];
        }
    }
    sort($categories);
    return $categories;
}