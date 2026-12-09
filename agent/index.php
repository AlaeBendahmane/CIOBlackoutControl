<?php
require_once __DIR__ . '/../includes/bootstrap.php';

agent_required();

// Retrieve flash message
$flash = get_flash();

// Check if the agent is finishing an existing blackout
$editingBlackout = null;

if (isset($_GET['finish'])) {
  $stmtEdit = $pdo->prepare(
    'SELECT id, start_datetime, comment
         FROM blackouts
         WHERE id = ?
           AND agent_id = ?
           AND isShown = 1
           AND end_datetime IS NULL'
  );

  $stmtEdit->execute([
    (int)$_GET['finish'],
    $_SESSION['agent_pk']
  ]);

  $editingBlackout = $stmtEdit->fetch(PDO::FETCH_ASSOC);
}

// Retrieve all blackouts belonging to this agent
$stmt = $pdo->prepare(
  'SELECT id, start_datetime, end_datetime, comment, created_at
     FROM blackouts
     WHERE agent_id = ?
        AND isShown = 1
     ORDER BY start_datetime DESC'
);

$stmt->execute([$_SESSION['agent_pk']]);
$rows = $stmt->fetchAll();

// Load header after retrieving the data
require __DIR__ . '/../includes/header.php';
?>

<div class="page-heading">
  <div>
    <div class="eyebrow">
      <span class="eyebrow-line"></span>
      ESPACE DE TRAVAIL DE L'AGENT
    </div>

    <h1>
      <?= e($_SESSION['fullName']) ?>
      <span class="heading-dot">
        #<?= substr(e($_SESSION['agent_id']), 2) ?>
      </span>
    </h1>

    <p class="muted">
      Vous êtes vérifié et connecté. Saisissez les informations relatives à la panne.
    </p>
  </div>

  <div class="connected-pill">
    <span class="live-dot"></span>
    Connecté
  </div>
</div>

<?php if ($flash): ?>
  <div class="alert <?= e($flash['type']) ?>">
    <?= e($flash['message']) ?>
  </div>
<?php endif; ?>


<!-- BLACKOUT FORM -->
<section
  id="blackout-form"
  class="content-card form-card <?= $editingBlackout ? 'finish-mode' : '' ?>">

  <div class="card-heading">
    <div>
      <p class="section-kicker">
        <?= $editingBlackout ? 'TERMINER UNE PANNE' : 'NOUVELLE PANNE' ?>
      </p>

      <h2>
        <?= $editingBlackout
          ? 'Enregistrer la fin de la coupure'
          : 'Soumettre une coupure' ?>
      </h2>

      <p class="muted">
        <?= $editingBlackout
          ? 'Renseignez la date et l’heure réelles de fin.'
          : 'Veuillez renseigner les informations concernant la panne.' ?>
      </p>
    </div>

    <div class="heading-symbol">
      <?= $editingBlackout ? '✓' : '＋' ?>
    </div>
  </div>


  <form
    method="post"
    action="<?= $editingBlackout ? 'close.php' : 'submit.php' ?>"
    class="blackout-form"
    data-blackout-form>

    <input
      type="hidden"
      name="csrf_token"
      value="<?= e(csrf_token()) ?>">


    <?php if ($editingBlackout): ?>

      <!-- FINISH EXISTING BLACKOUT -->

      <input
        type="hidden"
        name="blackout_id"
        value="<?= (int)$editingBlackout['id'] ?>">

      <div class="form-grid">

        <div class="form-group">
          <label for="start_datetime">
            Début de la panne à l'heure Belge
          </label>

          <input
            class="field"
            type="datetime-local"
            id="start_datetime"
            value="<?= e(date(
                      'Y-m-d\TH:i',
                      strtotime($editingBlackout['start_datetime'])
                    )) ?>"
            disabled>
        </div>


        <div class="form-group">
          <label for="end_datetime">
            Fin de la panne à l'heure Belge<em>*</em>
          </label>

          <input
            class="field"
            type="datetime-local"
            id="end_datetime"
            name="end_datetime"
            required>

          <small class="field-hint">
            Saisissez la date et l'heure de rétablissement.
          </small>
        </div>


        <div class="form-group form-wide">
          <label for="comment">
            Commentaire
            <span class="optional">FACULTATIF</span>
          </label>

          <textarea
            class="field textarea"
            id="comment"
            name="comment"
            maxlength="500"
            placeholder="Ajoutez ou modifiez votre commentaire..."><?= e($editingBlackout['comment'] ?? '') ?></textarea>
        </div>

      </div>


      <div class="form-actions">

        <a href="index.php" class="btn btn-secondary">
          Annuler
        </a>

        <button class="btn btn-primary" type="submit">
          Confirmer la fin <span>✓</span>
        </button>

      </div>


    <?php else: ?>

      <!-- CREATE NEW BLACKOUT -->

      <div class="form-grid">

        <div class="form-group">
          <label for="start_datetime">
            Début de la panne à l'heure Belge<em>*</em>
          </label>

          <input
            class="field"
            type="datetime-local"
            id="start_datetime"
            name="start_datetime"
            required>

          <small class="field-hint">
            Sélectionnez le début de la panne à l'heure Belge.
          </small>
        </div>


        <div class="form-group">
          <label for="end_datetime">
            Fin de la panne à l'heure Belge
          </label>

          <input
            class="field"
            type="datetime-local"
            id="end_datetime"
            name="end_datetime">

          <small class="field-hint">
            Facultatif si la panne est toujours en cours.
          </small>
        </div>


        <div class="form-group form-wide">
          <label for="comment">
            Commentaire
            <span class="optional">FACULTATIF</span>
          </label>

          <textarea
            class="field textarea"
            id="comment"
            name="comment"
            maxlength="500"
            placeholder="Ajoutez une courte note pour votre département IT..."></textarea>
        </div>

      </div>


      <div class="form-actions">

        <span class="muted tiny">
          Les champs marqués d'un * sont obligatoires.
        </span>

        <button class="btn btn-primary" type="submit">
          Soumettre <span>→</span>
        </button>

      </div>

    <?php endif; ?>

  </form>

</section>



<!-- BLACKOUT HISTORY -->
<section class="content-card">

  <div class="card-heading">

    <div>
      <p class="section-kicker">
        HISTORIQUE
      </p>

      <h2>
        Soumissions précédentes
      </h2>
    </div>

    <span class="count-badge">
      <?= count($rows) ?> Pannes
    </span>

  </div>


  <?php if (!$rows): ?>

    <div class="empty-state">

      <div class="empty-icon">◷</div>

      <h3>
        Aucune panne signalée pour le moment.
      </h3>

      <p>
        Les périodes de coupure que vous avez signalées apparaîtront ici.
      </p>

    </div>

  <?php else: ?>

    <div class="table-wrap">

      <table>

        <thead>
          <tr>
            <th>DÉBUT</th>
            <th>FIN</th>
            <th>DURÉE</th>
            <th>COMMENTAIRE</th>
            <th class="sticky-action">État</th>
          </tr>
        </thead>


        <tbody>

          <?php foreach ($rows as $r): ?>

            <?php
            $isOngoing = empty($r['end_datetime']);

            $duration = (new DateTime($r['start_datetime']))->diff(
              $isOngoing
                ? new DateTime()
                : new DateTime($r['end_datetime'])
            );
            ?>

            <tr>

              <td>
                <?= e(date(
                  'd M Y, H:i',
                  strtotime($r['start_datetime'])
                )) ?>
              </td>


              <td>

                <?php if ($isOngoing): ?>

                  <span class="status-badge ongoing">
                    <span class="status-dot"></span>
                    En cours
                  </span>

                <?php else: ?>

                  <?= e(date(
                    'd M Y, H:i',
                    strtotime($r['end_datetime'])
                  )) ?>

                <?php endif; ?>

              </td>


              <td>
                <span class="duration-value">
                  <?= $duration->days ?>j
                  <?= $duration->h ?>h
                  <?= $duration->i ?>min
                </span>
              </td>


              <td>
                <?= e($r['comment'] ?: '—') ?>
              </td>


              <td class="sticky-action">

                <?php if ($isOngoing): ?>

                  <a
                    href="index.php?finish=<?= (int)$r['id'] ?>#blackout-form"
                    class="btn btn-danger">
                    Clôturer
                  </a>

                <?php else: ?>

                  <span class="status-badge completed">
                    Terminée
                  </span>

                <?php endif; ?>

              </td>

            </tr>

          <?php endforeach; ?>

        </tbody>

      </table>

    </div>

  <?php endif; ?>

</section>


<?php require __DIR__ . '/../includes/footer.php'; ?>