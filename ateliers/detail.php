<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = $_GET['id'] ?? '';
$atelier = is_string($id) ? trouverAtelier($ateliers, $id) : null;

// Le statut HTTP doit être défini avant tout affichage
if ($atelier === null) {
    http_response_code(404);
}

$titrePage = $atelier === null ? 'Atelier introuvable' : $atelier['titre'];
require PROJECT_ROOT . '/fragments/entete.php';
?>
<?php if ($atelier === null): ?>
    <h1>Atelier introuvable</h1>
    <p>L’identifiant est absent ou inconnu.</p>
<?php else: ?>
    <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
    <h1><?= htmlspecialchars($atelier['titre']) ?></h1>
    <ul>
        <li><?= 'Jour : ' . $atelier['jour'] ?></li>
        <li><?= 'Capacité : ' . $atelier['capacite'] ?></li>
        <li><?= 'Inscrits : ' . $atelier['inscrits'] ?></li>
        <li><?= 'Places restantes : ' . $places ?></li>
        <li><?= 'Statut : ' . statutAtelier($places) ?></li>
    </ul>
    <?php if ($places > 0): ?>
        <p><a href="<?= BASE_URL ?>ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>">Demander à participer</a></p>
    <?php endif; ?>
<?php endif; ?>
<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
