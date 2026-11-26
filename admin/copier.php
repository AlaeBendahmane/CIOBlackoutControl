<?php
require_once __DIR__ . '/../includes/bootstrap.php';
admin_required();

$where  = [];
$params = [];

// ⚠ Rename these GET keys to match your list page's filter fields
if (!empty($_GET['date_from'])) {
    $where[] = 'b.start_datetime >= :date_from';
    $params[':date_from'] = $_GET['date_from'] . ' 00:00:00';
}
if (!empty($_GET['date_to'])) {
    $where[] = 'b.start_datetime <= :date_to';
    $params[':date_to'] = $_GET['date_to'] . ' 23:59:59';
}
if (!empty($_GET['agent_id'])) {
    $where[] = 'a.agent_id = :agent_id';
    $params[':agent_id'] = $_GET['agent_id'];
}
if (!empty($_GET['q'])) {
    $where[] = 'b.comment LIKE :q';
    $params[':q'] = '%' . $_GET['q'] . '%';
}

$sql = 'SELECT a.agent_id, a.name, a.firstName, b.start_datetime, b.end_datetime, b.comment
        FROM blackouts b
        JOIN agents a ON a.id = b.agent_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY b.start_datetime DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$clean = fn($s) => preg_replace('/[\t\r\n]+/', ' ', (string)$s);
$lines = [];

while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $label = $r['name'] . ' ' . $r['firstName'] . ' (' .
             strtolower(substr($r['agent_id'], 0, 2)) . substr($r['agent_id'], 2) . ')';

    $lines[] = implode("\t", [
        '', '', '', '', '', '',                       // 1-6
        $clean($label),                               // 7
        '', '',                                       // 8-9
        'Prob IT',                                    // 10
        '',                                           // 11
        date('G:i', strtotime($r['start_datetime'])), // 12
        '',                                           // 13 (end time, left empty)
        '', '',                                       // 14-15
        '',                                           // 16 (comment, left empty)
    ]);
}
$tsv = implode("\n", $lines);
?>
<a href="javascript:history.back()">← Retour</a>
<p><?= count($lines) ?> ligne(s)</p>
<button id="copy">Copier pour Excel</button>
<span id="msg"></span>

<script>
const data = <?= json_encode($tsv, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
document.getElementById('copy').onclick = async () => {
    await navigator.clipboard.writeText(data);
    document.getElementById('msg').textContent = ' Copié ! Sélectionnez la cellule A1 dans Excel puis Ctrl+V.';
};
</script>