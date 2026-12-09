<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['agent_pk'])) {
  $stmt = $pdo->prepare(
    'SELECT id
         FROM blackouts
         WHERE agent_id = ?
           AND isShown = 1
           AND end_datetime IS NULL
         ORDER BY start_datetime DESC
         LIMIT 1'
  );

  $stmt->execute([$_SESSION['agent_pk']]);
  $ongoingBlackout = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($ongoingBlackout) {
    header('Location: agent/index.php?finish=' . (int)$ongoingBlackout['id']);
  } else {
    header('Location: agent/index.php');
  }
  // header('Location: agent/index.php');
  exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $agentId = strtolower(trim($_POST['agent_id'] ?? ''));
  if (!preg_match('/^[iI][dD][0-9]{6}$/', $agentId)) {
    $error = 'Saisissez un identifiant au format ID123456.';
  } else {
    $stmt = $pdo->prepare('SELECT id, agent_id , name ,firstName FROM agents WHERE agent_id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$agentId]);
    $agent = $stmt->fetch();
    if ($agent) {
      session_regenerate_id(true);
      $_SESSION['agent_pk'] = (int)$agent['id'];
      $_SESSION['agent_id'] = $agent['agent_id'];
      $_SESSION['fullName'] = strtoupper($agent['name']) . ' ' . ucfirst(strtolower($agent['firstName']));
      $stmt = $pdo->prepare(
        'SELECT id
                 FROM blackouts
                 WHERE agent_id = ?
                   AND isShown = 1
                   AND end_datetime IS NULL
                 ORDER BY start_datetime DESC
                 LIMIT 1'
      );

      $stmt->execute([$_SESSION['agent_pk']]);
      $ongoingBlackout = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($ongoingBlackout) {
        header('Location: agent/index.php?finish=' . (int)$ongoingBlackout['id']);
      } else {
        header('Location: agent/index.php');
      }
      // header('Location: agent/index.php');
      exit;
    }
    $error = 'Cet identifiant est introuvable ou n\'est pas autorisé. Veuillez contacter votre administrateur.';
  }
}

require __DIR__ . '/includes/header.php';
?>
<section class="auth-layout">
  <div class="auth-copy">
    <div class="eyebrow"><span class="eyebrow-line"></span> ACCÈS AGENT</div>
    <h1>Call <span>InOut</span></h1>
    <p>Saisissez les détails de la panne en quelques étapes simples pour nous aider à recueillir et à centraliser les données relatives aux pannes.</p>
  </div>
  <div class="auth-card">

    <p class="section-kicker">BIENVENUE</p>
    <h2>Accédez à votre session</h2>
    <p class="muted">Saisissez votre identifiant pour accéder au formulaire de déclaration des pannes.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label for="agent_id">ID PROXIMUS</label>
      <input id="agent_id" name="agent_id" class="field field-large" placeholder="ID123456" maxlength="9" pattern="[iI][dD][0-9]{6}" autocomplete="username" value="ID" required>
      <small class="field-hint">Format : ID suivi des chiffres</small>
      <button class="btn btn-primary btn-full" type="submit">S'authentifier<span>→</span></button>
    </form>
    <div class="card-foot">Besoin d'accès? <span> Contactez votre équipe informatique.</span></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>