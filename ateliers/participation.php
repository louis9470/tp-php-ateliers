<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$envoi = $_SERVER['REQUEST_METHOD'] === 'POST';

// En POST, l'identifiant vient du champ caché ; en GET, de l'URL
$id = $envoi ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$atelier = is_string($id) ? trouverAtelier($ateliers, $id) : null;
$places = $atelier === null ? 0 : placesRestantes($atelier['capacite'], $atelier['inscrits']);
$ouvert = $atelier !== null && $places > 0;

if ($atelier === null) {
    http_response_code(404);
}

$prenom = '';
$quantite = '';
$erreurs = [];
$succes = false;

if ($envoi && $ouvert) {
    $prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
    $quantite = is_string($_POST['quantite'] ?? null) ? trim($_POST['quantite']) : '';

    if ($prenom === '') {
        $erreurs[] = 'Indiquez votre prénom.';
    }

    // Renvoie false si la saisie n'est pas un entier (ex. 1,5 ou abc)
    $nombre = filter_var($quantite, FILTER_VALIDATE_INT);

    if ($nombre === false || $nombre < 1 || $nombre > 3) {
        $erreurs[] = 'Le nombre de places doit être un entier entre 1 et 3.';
    } elseif ($nombre > $places) {
        $erreurs[] = 'Il reste seulement ' . $places . ' places.';
    }

    $succes = count($erreurs) === 0;
}

$titrePage = 'Demande de participation';
require PROJECT_ROOT . '/fragments/entete.php';
?>
<h1>Demande de participation</h1>

<?php if ($atelier === null): ?>
    <p>Atelier introuvable.</p>
<?php elseif (!$ouvert): ?>
    <h2><?= htmlspecialchars($atelier['titre']) ?></h2>
    <p>Cet atelier est complet.</p>
<?php elseif ($succes): ?>
    <h2>Récapitulatif</h2>
    <ul>
        <li>Prénom : <?= htmlspecialchars($prenom) ?></li>
        <li>Atelier : <?= htmlspecialchars($atelier['titre']) ?></li>
        <li>Places demandées : <?= htmlspecialchars((string) $nombre) ?></li>
    </ul>
    <p>Cette demande ne réserve pas de place.</p>
<?php else: ?>
    <h2><?= htmlspecialchars($atelier['titre']) ?></h2>

    <?php foreach ($erreurs as $erreur): ?>
        <p role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endforeach; ?>

    <!-- novalidate : permet de tester la validation côté serveur -->
    <form method="post" action="<?= BASE_URL ?>ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>" novalidate>
        <input type="hidden" name="id" value="<?= htmlspecialchars($atelier['id']) ?>">

        <p>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>">
        </p>
        <p>
            <label for="quantite">Nombre de places (1 à 3)</label>
            <input type="text" inputmode="numeric" id="quantite" name="quantite" value="<?= htmlspecialchars($quantite) ?>">
        </p>
        <button type="submit">Envoyer</button>
    </form>
<?php endif; ?>
<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
