
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

admin_required();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
    exit;
}

if (!hash_equals(csrf_token(), $_POST['csrf_token'] ?? '')) {
    echo json_encode([
        'success' => false,
        'message' => 'Requête invalide.'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE blackouts
        SET isShown = 0
        WHERE isShown = 1
    ");

    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Historique vidé avec succès.',
        'count' => $stmt->rowCount()
    ]);
} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors du vidage de l’historique.'
    ]);
}
