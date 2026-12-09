
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

agent_required();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['blackout_id'] ?? 0);

if ($id <= 0) {
    flash('error', 'Panne invalide.');
    header('Location: index.php');
    exit;
}

// CSRF validation
if (!hash_equals(csrf_token(), $_POST['csrf_token'] ?? '')) {
    flash('error', 'Requête invalide.');
    header('Location: index.php?finish=' . $id . '#blackout-form');
    exit;
}

$end = trim($_POST['end_datetime'] ?? '');
$comment = trim($_POST['comment'] ?? '');

$endDate = DateTime::createFromFormat('!Y-m-d\TH:i', $end);

if (
    !$endDate ||
    $endDate->format('Y-m-d\TH:i') !== $end ||
    strlen($comment) > 500
) {
    flash('error', 'Veuillez vérifier la date de fin et le commentaire.');
    header('Location: index.php?finish=' . $id . '#blackout-form');
    exit;
}


// Retrieve the original blackout
$stmtStart = $pdo->prepare(
    'SELECT start_datetime
     FROM blackouts
     WHERE id = ?
       AND agent_id = ?
        AND isShown = 1
       AND end_datetime IS NULL'
);

$stmtStart->execute([
    $id,
    $_SESSION['agent_pk']
]);

$blackout = $stmtStart->fetch(PDO::FETCH_ASSOC);

if (!$blackout) {
    flash('error', 'Impossible de trouver cette panne.');
    header('Location: index.php');
    exit;
}


// Check that the end date is later than the start date
$startDate = new DateTime($blackout['start_datetime']);

if ($endDate <= $startDate) {
    flash('error', 'La date de fin doit être après la date de début.');
    header('Location: index.php?finish=' . $id . '#blackout-form');
    exit;
}


// Update blackout
$stmt = $pdo->prepare(
    'UPDATE blackouts
     SET end_datetime = ?, comment = ?
     WHERE id = ?
       AND agent_id = ?
       AND end_datetime IS NULL
       AND start_datetime < ?'
);

$stmt->execute([
    $endDate->format('Y-m-d H:i:s'),
    $comment !== '' ? $comment : null,
    $id,
    $_SESSION['agent_pk'],
    $endDate->format('Y-m-d H:i:s')
]);

if ($stmt->rowCount() === 0) {
    flash('error', 'Impossible de modifier cette panne.');
    header('Location: index.php?finish=' . $id . '#blackout-form');
    exit;
}


// Success
flash('success', 'La panne a été clôturée avec succès.');

header('Location: index.php');
exit;
