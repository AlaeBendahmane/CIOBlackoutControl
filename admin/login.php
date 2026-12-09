<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (!empty($_SESSION['admin_pk'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_pk'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Nom d\'utilisateur ou mot de passe incorrect.';
}

$adminView = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="login-wrap">
    <div class="auth-card admin-login">
        <div class="card-icon">⌘</div>
        <p class="section-kicker">ZONE RESTREINTE</p>
        <h2>Connexion administrateur</h2>
        <p class="muted">Connectez-vous pour surveiller et gérer les pannes.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Nom d'utilisateur</label><input class="field" name="username" autocomplete="username" required>
            <label>Mot de passe</label><input class="field" type="password" name="password" autocomplete="current-password" required>
            <button class="btn btn-primary btn-full">Se connecter <span>→</span></button>
        </form>
        <div class="card-foot"><a href="<?= e(APP_BASE_URL) ?>/index.php">← Retour au portail des agents</a></div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>