<?php

require_once __DIR__ . '/../config.php';
require_once PROJECT_ROOT . '/fragments/fonctions.php';

$ateliers = require PROJECT_ROOT . '/fragments/donnees.php';
$identifiant = $_GET['id'] ?? '';
$atelier = rechercherAtelier($ateliers, $identifiant);

if ($atelier === null) {
    http_response_code(404);
    echo '<header><a href="../index.php">Retour au programme</a></header>';
    echo '<p>Atelier introuvable.</p>';
    exit;
}

$placesRestantes = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']);
?>
<header><a href="../index.php">Retour au programme</a></header>
<h1><?= $atelier['titre'] ?></h1>
<p>Jour <?= $atelier['jour'] ?></p>
<p>Capacité : <?= $atelier['capacite'] ?></p>
<p>Inscrits : <?= $atelier['inscrits'] ?></p>
<p>Places restantes : <?= $placesRestantes ?></p>
<p>Statut : <?= obtenirStatut($placesRestantes) ?></p>
<?php if ($placesRestantes > 0): ?>
    <a href="participation.php?id=<?= $atelier['id'] ?>">Demander à participer</a>
<?php endif; ?>
