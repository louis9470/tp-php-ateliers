<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

// Filtre par jour
$jour = $_GET['jour'] ?? null;
$erreur = '';
$selection = [];

if ($jour === null) {
    $selection = $ateliers;
} elseif ($jour === '1' || $jour === '2') {
    foreach ($ateliers as $atelier) {
        if ($atelier['jour'] === $jour) {
            $selection[] = $atelier;
        }
    }
} else {
    $erreur = 'Jour inconnu : choisissez le jour 1 ou le jour 2.';
}

// Total des places restantes
$totalPlaces = 0;
foreach ($selection as $atelier) {
    $totalPlaces += placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

// Premier atelier avec de la place
$aDecouvrir = null;
$i = 0;
while ($i < count($selection) && $aDecouvrir === null) {
    if (placesRestantes($selection[$i]['capacite'], $selection[$i]['inscrits']) > 0) {
        $aDecouvrir = $selection[$i];
    }
    $i++;
}

$titrePage = 'Programme des ateliers';
require PROJECT_ROOT . '/fragments/entete.php';
?>
<h1>Programme des ateliers</h1>

<nav>
    <a href="<?= BASE_URL ?>index.php">Tous les jours</a>
    <?php for ($numero = 1; $numero <= 2; $numero++): ?>
        <a href="<?= BASE_URL ?>index.php?jour=<?= $numero ?>"><?= 'Jour ' . $numero ?></a>
    <?php endfor; ?>
</nav>

<?php if ($erreur !== ''): ?>
    <p><?= $erreur ?></p>
<?php endif; ?>

<p><?= 'Ateliers affichés : ' . count($selection) ?></p>
<p><?= 'Places restantes au total : ' . $totalPlaces ?></p>

<ul>
    <?php foreach ($selection as $atelier): ?>
        <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
        <li>
            <strong><?= htmlspecialchars($atelier['titre']) ?></strong>
            <?= ' · Jour ' . $atelier['jour'] . ' · Places restantes : ' . $places ?>
            · <a href="<?= BASE_URL ?>ateliers/detail.php?id=<?= urlencode($atelier['id']) ?>">Voir la fiche</a>
        </li>
    <?php endforeach; ?>
</ul>

<h2>Atelier à découvrir</h2>
<?php if ($aDecouvrir !== null): ?>
    <p><?= htmlspecialchars($aDecouvrir['titre']) ?></p>
<?php else: ?>
    <p>Aucun atelier disponible dans cette sélection.</p>
<?php endif; ?>
<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
