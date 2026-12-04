<?php
require_once 'data/livres.php';
require_once 'includes/fonctions.php';

$idParam = isset($_GET['id']) ? $_GET['id'] : null;
$livre = null;
$erreur = '';

// Vérification de la validité de l'ID passé en paramètre GET
if ($idParam !== null && filter_var($idParam, FILTER_VALIDATE_INT) !== false) {
    $id = (int)$idParam;
    $livre = trouverLivreParId($livres, $id);
    
    if ($livre === null) {
        $erreur = "Aucun livre ne correspond à l'identifiant #" . $id . ".";
    }
} else {
    $erreur = "Identifiant de livre manquant ou invalide dans l'URL.";
}

include 'includes/header.php';
?>

<h2>Détails du Livre</h2>

<?php if (!empty($erreur)): ?>
    <div class="alert alert-error">
        <p>⚠️ <?= htmlspecialchars($erreur) ?></p>
    </div>
    <p><a href="catalogue.php" class="btn">Retour au catalogue</a></p>
<?php else: ?>
    <div class="detail-card">
        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
        <p><strong>Année de publication :</strong> <?= (int)$livre['annee'] ?></p>
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($livre['categorie']) ?></p>
        <p><strong>Prix :</strong> <?= number_format($livre['prix'], 2, ',', ' ') ?> €</p>
        <p><strong>Statut :</strong> 
            <span class="badge <?= $livre['disponible'] ? 'badge-success' : 'badge-danger' ?>">
                <?= $livre['disponible'] ? 'Disponible à l\'emprunt' : 'Actuellement emprunté' ?>
            </span>
        </p>
        <div class="mt-20">
            <a href="catalogue.php" class="btn">← Retour au catalogue</a>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>