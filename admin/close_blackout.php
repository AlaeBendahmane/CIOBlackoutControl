
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

admin_required();

header('Content-Type: application/json; charset=utf-8');

function closeResponse($success, $message)
{
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    closeResponse(false, 'Méthode non autorisée.');
}

if (!hash_equals(csrf_token(), $_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    closeResponse(false, 'Requête invalide.');
}

$id = filter_input(INPUT_POST, 'blackout_id', FILTER_VALIDATE_INT);
$endInput = trim($_POST['end_datetime'] ?? '');
$comment = trim($_POST['comment'] ?? '');

if (!$id || $id <= 0) {
    closeResponse(false, 'Blackout invalide.');
}

if ($endInput === '') {
    closeResponse(false, 'Veuillez saisir la date et l’heure de fin.');
}

if (mb_strlen($comment) > 500) {
    closeResponse(false, 'Le commentaire ne peut pas dépasser 500 caractères.');
}

$endDate = DateTime::createFromFormat('!Y-m-d\TH:i', $endInput);
$errors = DateTime::getLastErrors();

if (
    !$endDate ||
    ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
    $endDate->format('Y-m-d\TH:i') !== $endInput
) {
    closeResponse(false, 'Format de date invalide.');
}

try {
    $stmt = $pdo->prepare("
        SELECT start_datetime
        FROM blackouts
        WHERE id = ? AND end_datetime IS NULL
        LIMIT 1
    ");
    $stmt->execute([$id]);

    $blackout = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$blackout) {
        closeResponse(false, 'Ce blackout est introuvable ou déjà clôturé.');
    }

    $startDate = new DateTime($blackout['start_datetime']);

    if ($endDate <= $startDate) {
        closeResponse(false, 'La date de fin doit être postérieure à la date de début.');
    }

    $update = $pdo->prepare("
        UPDATE blackouts
        SET end_datetime = ?, comment = ?
        WHERE id = ? AND end_datetime IS NULL
    ");

    $update->execute([
        $endDate->format('Y-m-d H:i:s'),
        $comment !== '' ? $comment : null,
        $id
    ]);

    if ($update->rowCount() !== 1) {
        closeResponse(false, 'Le blackout a déjà été clôturé.');
    }

    closeResponse(true, 'Blackout clôturé avec succès.');
} catch (PDOException $e) {
    http_response_code(500);
    closeResponse(false, 'Une erreur est survenue lors de la clôture.');
}
