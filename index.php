<?php

require_once __DIR__ . '/config.php';
require_once PROJECT_ROOT . '/fragments/fonctions.php';

$ateliers = require PROJECT_ROOT . '/fragments/donnees.php';
$jourDemande = $_GET['jour'] ?? null;
$filtreInvalide = $jourDemande !== null
    && $jourDemande !== '1'
    && $jourDemande !== '2';

$ateliersAffiches = [];
$totalPlacesRestantes = 0;
if (!$filtreInvalide) {
    foreach ($ateliers as $atelier) {
        if ($jourDemande === null || $atelier['jour'] === $jourDemande) {
            $ateliersAffiches[] = $atelier;
            $totalPlacesRestantes += calculerPlacesRestantes(
                $atelier['capacite'],
                $atelier['inscrits']
            );
        }
    }
}

$nombreAteliers = count($ateliersAffiches);
$libelleAteliers = $nombreAteliers . ' atelier'
    . ($nombreAteliers === 1 ? ' affiché' : 's affichés');
$libellePlacesRestantes = $totalPlacesRestantes . ' place'
    . ($totalPlacesRestantes === 1 ? ' restante' : 's restantes');

$indexAtelier = 0;
while (
    $indexAtelier < $nombreAteliers
    && calculerPlacesRestantes(
        $ateliersAffiches[$indexAtelier]['capacite'],
        $ateliersAffiches[$indexAtelier]['inscrits']
    ) === 0
) {
    $indexAtelier++;
}
?>
<h1>Programme des ateliers</h1>
<nav>
    <a href="index.php">Tous les jours</a>
    <?php for ($jour = 1; $jour <= 2; $jour++): ?>
        <a href="index.php?jour=<?= $jour ?>">Jour <?= $jour ?></a>
    <?php endfor; ?>
</nav>

<?php if ($filtreInvalide): ?>
    <p>Jour invalide. Choisissez le jour 1 ou le jour 2.</p>
<?php else: ?>
    <p><?= $libelleAteliers ?></p>
    <p><?= $libellePlacesRestantes ?></p>
    <ul>
        <?php foreach ($ateliersAffiches as $atelier): ?>
            <?php $placesRestantes = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
            <li>
                <?= $atelier['titre'] ?> — Jour <?= $atelier['jour'] ?> —
                <?= $placesRestantes ?> place<?= $placesRestantes === 1 ? ' restante' : 's restantes' ?> —
                <?= obtenirStatut($placesRestantes) ?> —
                <a href="ateliers/detail.php?id=<?= $atelier['id'] ?>">Voir la fiche</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Atelier à découvrir</h2>
    <?php if ($indexAtelier < $nombreAteliers): ?>
        <p><?= $ateliersAffiches[$indexAtelier]['titre'] ?></p>
    <?php else: ?>
        <p>Aucun atelier disponible dans cette sélection.</p>
    <?php endif; ?>
<?php endif; ?>
