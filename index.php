<?php
require_once __DIR__ . '/data/livres.php';
require_once 'includes/fonctions.php';

$totalLivres = count($livres);
$totalDisponibles = compterLivresDisponibles($livres);

include 'includes/header.php';
?>

<div class="hero">
    <h2>Bienvenue à la Médiathèque IPNET</h2>
    <p>Découvrez notre collection de livres et plongez dans un monde de savoir et d'évasion.</p>
    
    <div class="stats-box">
        <p> Nombre total de livres dans le catalogue : <strong><?= $totalLivres ?></strong></p>
        <p> Livres actuellement disponibles : <strong><?= $totalDisponibles ?></strong></p>
    </div>

    <div class="actions">
        <a href="catalogue.php" class="btn btn-large">Accéder au Catalogue</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>