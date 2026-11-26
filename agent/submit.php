
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

agent_required();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

verify_csrf();

$start = trim($_POST['start_datetime'] ?? '');
$end = trim($_POST['end_datetime'] ?? '');
$comment = trim($_POST['comment'] ?? '');


// Validate start date
$startDate = DateTime::createFromFormat('!Y-m-d\TH:i', $start);

if (
    !$startDate ||
    $startDate->format('Y-m-d\TH:i') !== $start
) {
    flash('error', 'Veuillez saisir une date de début valide.');
    header('Location: index.php#blackout-form');
    exit;
}


// Validate optional end date
$endDate = null;

if ($end !== '') {

    $endDate = DateTime::createFromFormat('!Y-m-d\TH:i', $end);

    if (
        !$endDate ||
        $endDate->format('Y-m-d\TH:i') !== $end ||
        $endDate <= $startDate
    ) {
        flash(
            'error',
            'La date de fin doit être postérieure à la date de début.'
        );

        header('Location: index.php#blackout-form');
        exit;
    }
}


// Validate comment
if (strlen($comment) > 500) {
    flash('error', 'Le commentaire ne peut pas dépasser 500 caractères.');
    header('Location: index.php#blackout-form');
    exit;
}


// Insert blackout
try {

    $stmt = $pdo->prepare(
        'INSERT INTO blackouts
         (agent_id, start_datetime, end_datetime, comment)
         VALUES (?, ?, ?, ?)'
    );

    $stmt->execute([
        $_SESSION['agent_pk'],
        $startDate->format('Y-m-d H:i:s'),
        $endDate ? $endDate->format('Y-m-d H:i:s') : null,
        $comment !== '' ? $comment : null
    ]);
    $newBlackoutId = (int)$pdo->lastInsertId();

    if ($endDate) {
        flash('success', 'Votre signalement de coupure a bien été transmis.');
    } else {
        flash('error', 'N\'oubliez pas de saisir l\'heure de fin.');
        header('Location: index.php?finish=' . $newBlackoutId . '#blackout-form');
        exit;
    }
} catch (PDOException $e) {

    // Log the real error for the developer
    error_log($e->getMessage());

    flash(
        'error',
        'Nous n\'avons pas pu enregistrer votre demande. Veuillez réessayer.'
    );
}

header('Location: index.php');
exit;
