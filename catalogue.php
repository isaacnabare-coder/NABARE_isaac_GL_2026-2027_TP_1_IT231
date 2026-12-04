<?php
require_once 'data/livres.php';
require_once 'includes/fonctions.php';

// Gestion du filtre par catégorie via $_GET
$categorieFiltre = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';
$categoriesList = obtenirCategories($livres);

if ($categorieFiltre !== '') {
    $livresAffiches = filtrerParCategorie($livres, $categorieFiltre);
} else {
    $livresAffiches = $livres;
}

include 'includes/header.php';
?>

<h2>Catalogue des Livres</h2>

<!-- Menu de filtrage -->
<div class="filter-bar">
    <span>Filtrer par catégorie : </span>
    <a href="catalogue.php" class="filter-btn <?= $categorieFiltre === '' ? 'active' : '' ?>">Tous</a>
    <?php foreach ($categoriesList as $cat): ?>
        <a href="catalogue.php?categorie=<?= urlencode($cat) ?>" class="filter-btn <?= strcasecmp($categorieFiltre, $cat) === 0 ? 'active' : '' ?>">
            <?= htmlspecialchars($cat) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Vérification de l'existence de la catégorie si un filtre est appliqué -->
<?php if ($categorieFiltre !== '' && empty($livresAffiches)): ?>
    <p class="alert alert-error">Désolé, aucune catégorie ne correspond à « **<?= htmlspecialchars($categorieFiltre) ?>** » ou aucun livre n'y est rattaché.</p>
    <p><a href="catalogue.php" class="btn">Voir tout le catalogue</a></p>
<?php else: ?>
    <p class="results-count">Nombre de livres affichés : <strong><?= count($livresAffiches) ?></strong></p>

    <div class="grid-catalogue">
        <?php foreach ($livresAffiches as $livre): ?>
            <?= afficherLivre($livre) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>