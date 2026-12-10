<?php
require_once __DIR__ . '/../includes/bootstrap.php';
admin_required();
$search = trim($_GET['agent'] ?? '');
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(
        a.agent_id LIKE ?
        OR a.name LIKE ?
        OR a.firstName LIKE ?
        OR CONCAT(a.name, " ", a.firstName) LIKE ?
        OR CONCAT(a.firstName, " ", a.name) LIKE ?
    )';

    $searchTerm = '%' . $search . '%';

    $params = array_merge($params, [
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    ]);
}
if ($from !== '') {
    $where[] = 'b.start_datetime >= ?';
    $params[] = $from . ' 00:00:00';
}
if ($to !== '') {
    $where[] = 'b.start_datetime <= ?';
    $params[] = $to . ' 23:59:59';
}
$sql = 'SELECT b.*, a.agent_id ,a.name , a.firstName FROM blackouts b JOIN agents a ON a.id=b.agent_id AND b.isShown = 1';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY b.start_datetime DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$all = $stmt->fetchAll();
$rows = $all;
$totalAgents = (int)$pdo->query('SELECT COUNT(*) FROM agents WHERE is_active=1')->fetchColumn();
$totalAgentsDB = (int)$pdo->query('SELECT COUNT(*) FROM agents')->fetchColumn();
$totalAdmins = (int)$pdo->query('SELECT COUNT(*) FROM admins WHERE is_active=1')->fetchColumn();
$totalAdminsDB = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$now = date('Y-m-d H:i:s');
$activeStmt = $pdo->prepare('SELECT COUNT(*) FROM blackouts WHERE start_datetime <= ? AND isShown = 1 AND (end_datetime IS NULL OR end_datetime >= ?)');
$activeStmt->execute([$now, $now]);
$adminView = true;
$agentsStmt = $pdo->query(
    'SELECT id, agent_id, name, firstName, is_active, created_at
     FROM agents
     ORDER BY name ASC, firstName ASC'
);
$agents = $agentsStmt->fetchAll(PDO::FETCH_ASSOC);
$agentsCsrf = csrf_token();

$adminsStmt = $pdo->query("
    SELECT id, username, is_active, created_at
    FROM admins
    ORDER BY username ASC
");

$admins = $adminsStmt->fetchAll(PDO::FETCH_ASSOC);

$totalAdmins = (int) $pdo->query(
    "SELECT COUNT(*) FROM admins WHERE is_active = 1"
)->fetchColumn();

$totalAdminsDB = (int) $pdo->query(
    "SELECT COUNT(*) FROM admins"
)->fetchColumn();

$adminsCsrf = csrf_token();

require __DIR__ . '/../includes/header.php';
?>
<script id="agents-data" type="application/json">
    <?=
    json_encode(
        $agents,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    )
    ?>
</script>

<meta name="agents-csrf" content="<?= e($agentsCsrf) ?>">

<script id="admins-data" type="application/json">
    <?=
    json_encode(
        $admins,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    )
    ?>
</script>

<meta name="admins-csrf" content="<?= e($adminsCsrf) ?>">
<div class="page-heading">
    <div>
        <div class="eyebrow"><span class="eyebrow-line"></span> ESPACE DE TRAVAIL DE L'ADMINISTRATEUR</div>
        <h1>Dashboard<span class="heading-dot">.</span></h1>
    </div>
</div>
<div class="stats-grid">
    <div class="stat-card stat-card-settings">
        <a class="stat-settings-btn" title="Gérer les agents" id="manageAgentsBtn">
            ⚙
        </a>
        <span class="stat-label">Agents</span>
        <strong><?= $totalAgents ?>/<?= $totalAgentsDB ?></strong>
        <span class="stat-note">Comptes d'agents actifs</span>
    </div>
    <!--  -->
    <div class="stat-card stat-card-settings">
        <a class="stat-settings-btn" title="Gérer les administrateurs" id="manageAdminsBtn">
            ⚙
        </a>
        <span class="stat-label">Administrateurs</span>
        <strong><?= $totalAdmins ?>/<?= $totalAdminsDB ?></strong>
        <span class="stat-note">Comptes d'administrateurs actifs</span>
    </div>
    <!--  -->
</div>
<section class="content-card">

    <div class="card-heading">
        <div>
            <h2>Historique</h2>
        </div>
        <span class="count-badge"><?= count($rows) ?> résultats</span>
        <div class="card-menu">
            <button
                type="button"
                class="dots-btn"
                id="historyMenuBtn"
                aria-label="Ouvrir le menu"
                aria-expanded="false">
                ⋮
            </button>

            <div class="dropdown-menu" id="historyDropdown">
                <a href="export.php?<?= e(http_build_query($_GET)) ?>">
                    <span>↓</span>
                    Exporter le CSV
                </a>
                <a data-url="copier.php?<?= e(http_build_query($_GET)) ?>" id="copyExcelBtn">
                    <span>⧉</span>
                    Copier
                </a>
                <a id="clearHistoryBtn">
                    <span>X</span>
                    Vider
                </a>
            </div>
        </div>
    </div>

    <form class="filters" method="get">
        <div class="filter-field"><label>Agent ID</label><input class="field" name="agent" value="<?= e($search) ?>" placeholder="Search agent..."></div>
        <div class="filter-field"><label>Start date from</label><input class="field" type="date" name="from" value="<?= e($from) ?>"></div>
        <div class="filter-field"><label>Start date to</label><input class="field" type="date" name="to" value="<?= e($to) ?>"></div>
        <button class="btn btn-primary filter-btn">Apply filters</button><a class="btn btn-ghost filter-btn" href="index.php">Reset</a>

    </form>
    <?php if (!$rows): ?><div class="empty-state">
            <div class="empty-icon">⌕</div>
            <h3>Aucun enregistrement trouvé</h3>
            <p>Essayez de modifier votre recherche ou vos filtres.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>AGENT</th>
                        <th>DATE ET HEURE DE DÉBUT</th>
                        <th>DATE ET HEURE DE FIN</th>
                        <th>DURÉE</th>
                        <th>COMMENTAIRE</th>
                        <th>ACTION</th>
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
                            <td><span class="agent-cell"><strong>#<?= substr(e($r['agent_id']), 2) ?></strong></span></td>
                            <td><span class="agent-cell"><strong><?= e(strtoupper($r['name']) . ' ' . ucfirst(strtolower($r['firstName']))) ?></strong></span></td>
                            <td><?= e(date('d M Y', strtotime($r['start_datetime']))) ?><small class="table-sub"><?= e(date('H:i', strtotime($r['start_datetime']))) ?></small></td>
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
                            <td class="comment-cell"><?= e($r['comment'] ?: '—') ?></td>
                            <td>
                                <?php if (empty($r['end_datetime'])): ?>
                                    <button
                                        type="button"
                                        class="close-blackout-btn"
                                        data-id="<?= (int) $r['id'] ?>"
                                        data-start="<?= e(date('Y-m-d\TH:i', strtotime($r['start_datetime']))) ?>"
                                        data-comment="<?= e($r['comment'] ?? '') ?>">
                                        Clôturer
                                    </button>
                                <?php else: ?>
                                    <span class="status-completed">Terminée</span>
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