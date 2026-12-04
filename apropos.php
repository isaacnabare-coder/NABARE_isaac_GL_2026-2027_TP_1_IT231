<?php
require_once 'includes/header.php';
// Utilisation d'une fonction PHP pour la date du jour en français
date_default_timezone_set('Africa/Lome');
$dateJour = date('d/m/Y à H:i');
?>

<h2>À propos de la Médiathèque IPNET</h2>

<div class="about-content">
    <p>Bienvenue sur le portail officiel de la médiathèque de l'institut <strong>IPNET Next Generation</strong>.</p>
    <p>Ce site web a été conçu dans le cadre du TP1 de l'UE <strong>IT 231 - Développement Web I</strong> (Semestre 3 - Licence 2).</p>
    
    <div class="info-box">
        <p><strong>Date et heure actuelles du serveur :</strong> <?= htmlspecialchars($dateJour) ?></p>
        <p><strong>Niveau :</strong> Licence 2 (GL, WIM, DWM, IG, IA)</p>
        <p><strong>Chargé du Cours :</strong> M. EDOU Dodji</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>