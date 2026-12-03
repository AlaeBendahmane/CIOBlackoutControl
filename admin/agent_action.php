
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

admin_required();

header('Content-Type: application/json; charset=utf-8');

function respond($success, $message, $agents = [])
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'agents' => $agents
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Méthode non autorisée.');
}

if (!hash_equals(csrf_token(), $_POST['csrf_token'] ?? '')) {
    respond(false, 'Requête invalide.');
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add' || $action === 'update') {
        $id = (int)($_POST['agent_pk'] ?? 0);
        $agentId = strtoupper(trim($_POST['agent_id'] ?? ''));
        $name = trim($_POST['name'] ?? '');
        $firstName = trim($_POST['firstName'] ?? '');

        if (!preg_match('/^ID[0-9]{6}$/', $agentId)) {
            respond(false, 'ID invalide. Format attendu : ID123456.');
        }

        if ($name === '' || $firstName === '') {
            respond(false, 'Veuillez remplir tous les champs.');
        }

        if ($action === 'add') {
            $stmt = $pdo->prepare(
                'INSERT INTO agents (agent_id, name, firstName, is_active)
                 VALUES (?, ?, ?, 1)'
            );
            $stmt->execute([$agentId, $name, $firstName]);

            $message = 'Agent ajouté avec succès.';
        } else {
            if ($id <= 0) {
                respond(false, 'Agent invalide.');
            }

            $stmt = $pdo->prepare(
                'UPDATE agents
                 SET agent_id = ?, name = ?, firstName = ?
                 WHERE id = ?'
            );
            $stmt->execute([$agentId, $name, $firstName, $id]);

            $message = 'Agent modifié avec succès.';
        }
    } elseif ($action === 'deactivate' || $action === 'activate') {
        $id = (int)($_POST['agent_pk'] ?? 0);

        if ($id <= 0) {
            respond(false, 'Agent invalide.');
        }

        $status = $action === 'activate' ? 1 : 0;

        $stmt = $pdo->prepare(
            'UPDATE agents SET is_active = ? WHERE id = ?'
        );
        $stmt->execute([$status, $id]);

        $message = $action === 'activate'
            ? 'Compte agent réactivé avec succès.'
            : 'Compte agent désactivé avec succès.';
    } else {
        respond(false, 'Action inconnue.');
    }

    $agentsStmt = $pdo->query(
        'SELECT id, agent_id, name, firstName, is_active, created_at
         FROM agents
         ORDER BY name ASC, firstName ASC'
    );

    respond(true, $message, $agentsStmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        respond(false, 'Cet ID agent existe déjà.');
    }

    respond(false, 'Une erreur est survenue lors de l’opération.');
}
