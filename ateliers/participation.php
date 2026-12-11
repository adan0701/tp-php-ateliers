<?php

require_once __DIR__ . '/../config.php';
require_once PROJECT_ROOT . '/fragments/fonctions.php';

$ateliers = require PROJECT_ROOT . '/fragments/donnees.php';
$estPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$identifiant = $estPost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$atelier = rechercherAtelier($ateliers, $identifiant);
$placesRestantes = 0;
if ($atelier !== null) {
    $placesRestantes = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']);
}
$erreur = '';

if ($atelier !== null && $placesRestantes > 0) {
    if ($estPost) {
        $prenom = trim($_POST['prenom'] ?? '');
        $places = filter_var($_POST['places'] ?? '', FILTER_VALIDATE_INT);

        if ($prenom === '') {
            $erreur = 'Saisissez un prénom.';
        } elseif ($places === false || $places < 1 || $places > 3) {
            $erreur = 'Le nombre de places doit être un entier de 1 à 3.';
        } elseif ($places > $placesRestantes) {
            $erreur = 'Il reste seulement ' . $placesRestantes . ' place'
                . ($placesRestantes === 1 ? '' : 's') . '.';
        }
    }
} elseif ($atelier === null) {
    $erreur = 'Atelier introuvable.';
} else {
    $erreur = 'Cet atelier est complet.';
}
?>
<header><a href="../index.php">Retour au programme</a></header>
<h1>Demander à participer</h1>
<?php if ($atelier !== null): ?>
    <h2><?= $atelier['titre'] ?></h2>
<?php endif; ?>

<?php if ($erreur !== ''): ?>
    <p><?= $erreur ?></p>
<?php endif; ?>

<?php if ($estPost && $erreur === ''): ?>
    <p>
        <?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> demande
        <?= htmlspecialchars((string) $places, ENT_QUOTES, 'UTF-8') ?>
        place<?= $places === 1 ? '' : 's' ?> pour <?= $atelier['titre'] ?>.
    </p>
<?php elseif ($atelier !== null && $placesRestantes > 0): ?>
    <form method="post">
        <input type="hidden" name="id" value="<?= $atelier['id'] ?>">
        <label>Prénom <input type="text" name="prenom"></label>
        <label>Nombre de places <input type="number" name="places" min="1" max="3"></label>
        <button type="submit">Envoyer</button>
    </form>
<?php endif; ?>
