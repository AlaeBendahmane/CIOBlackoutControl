
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

admin_required();

header('Content-Type: application/json; charset=utf-8');

function respond($success, $message, $admins = [])
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'admins' => $admins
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
    if ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || strlen($username) > 80) {
            respond(false, 'Veuillez saisir un nom d’utilisateur valide (80 caractères maximum).');
        }

        if (strlen($password) < 8) {
            respond(false, 'Le mot de passe doit contenir au moins 8 caractères.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO admins (username, password_hash, is_active)
            VALUES (?, ?, 1)
        ");
        $stmt->execute([$username, $hash]);

    } elseif ($action === 'update') {
        $id = (int) ($_POST['admin_pk'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($id <= 0 || $username === '' || strlen($username) > 80) {
            respond(false, 'Informations invalides.');
        }

        if ($password !== '') {
            if (strlen($password) < 8) {
                respond(false, 'Le mot de passe doit contenir au moins 8 caractères.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE admins
                SET username = ?, password_hash = ?
                WHERE id = ?
            ");
            $stmt->execute([$username, $hash, $id]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE admins
                SET username = ?
                WHERE id = ?
            ");
            $stmt->execute([$username, $id]);
        }

    } elseif ($action === 'deactivate' || $action === 'activate') {
        $id = (int) ($_POST['admin_pk'] ?? 0);

        if ($id <= 0) {
            respond(false, 'Administrateur invalide.');
        }

        if ($action === 'deactivate') {
            // Prevent deactivating the last active administrator.
            $activeCount = (int) $pdo->query(
                "SELECT COUNT(*) FROM admins WHERE is_active = 1"
            )->fetchColumn();

            $target = $pdo->prepare(
                "SELECT is_active FROM admins WHERE id = ?"
            );
            $target->execute([$id]);
            $targetAdmin = $target->fetch(PDO::FETCH_ASSOC);

            if (!$targetAdmin) {
                respond(false, 'Administrateur introuvable.');
            }

            if ((int) $targetAdmin['is_active'] === 1 && $activeCount <= 1) {
                respond(false, 'Impossible de désactiver le dernier administrateur actif.');
            }

            // Prevent self-deactivation when the session ID is available.
            $currentAdminId = (int) ($_SESSION['admin_pk'] ?? 0);

            if ($currentAdminId > 0 && $currentAdminId === $id) {
                respond(false, 'Vous ne pouvez pas désactiver votre propre compte.');
            }

            $stmt = $pdo->prepare(
                "UPDATE admins SET is_active = 0 WHERE id = ?"
            );
            $stmt->execute([$id]);

        } else {
            $stmt = $pdo->prepare(
                "UPDATE admins SET is_active = 1 WHERE id = ?"
            );
            $stmt->execute([$id]);
        }

    } else {
        respond(false, 'Action inconnue.');
    }

    $adminsStmt = $pdo->query("
        SELECT id, username, is_active, created_at
        FROM admins
        ORDER BY username ASC
    ");

    $admins = $adminsStmt->fetchAll(PDO::FETCH_ASSOC);

    $message = [
        'add' => 'Administrateur ajouté avec succès.',
        'update' => 'Administrateur modifié avec succès.',
        'deactivate' => 'Administrateur désactivé.',
        'activate' => 'Administrateur réactivé.'
    ][$action];

    respond(true, $message, $admins);

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        respond(false, 'Ce nom d’utilisateur existe déjà.');
    }

    respond(false, 'Une erreur est survenue lors de l’opération.');
}
