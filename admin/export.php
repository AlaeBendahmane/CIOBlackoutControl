<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../vendor/autoload.php'; // composer require phpoffice/phpspreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

admin_required();

$where  = [];
$params = [];

// Date range (on start_datetime)
if (!empty($_GET['from'])) {
    $where[]  = 'b.start_datetime >= :from';
    $params[':from'] = $_GET['from'] . ' 00:00:00';
}
if (!empty($_GET['to'])) {
    $where[]  = 'b.start_datetime <= :to';
    $params[':to'] = $_GET['to'] . ' 23:59:59';
}

// Specific agent
// if (!empty($_GET['agent'])) {
//     $where[]  = 'a.agent_id = :agent';
//     $params[':agent'] = $_GET['agent'];
// }

// Text search in the comment
if (!empty($_GET['q'])) {
    $where[]  = 'b.comment LIKE :q';
    $params[':q'] = '%' . $_GET['q'] . '%';
}

$sql = 'SELECT a.agent_id, a.name, a.firstName, b.start_datetime, b.end_datetime, b.comment
        FROM blackouts b
        JOIN agents a ON a.id = b.agent_id
        AND b.isShown = 1'
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
    . ' ORDER BY b.start_datetime DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Blackouts');

// Convert a datetime string to an Excel time value (fraction of a day)
function excelTime(string $datetime): float
{
    $t = new DateTime($datetime);
    return ((int)$t->format('H') * 3600 + (int)$t->format('i') * 60 + (int)$t->format('s')) / 86400;
}

$row = 1;
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Columns 1-6: left empty (generated on your side)
    $sheet->setCellValue(
        "G$row",
        $r['name'] . ' ' . $r['firstName'] . ' (' .
            strtolower(substr($r['agent_id'], 0, 2)) . substr($r['agent_id'], 2) . ')'
    );      // 7: agent data
    // 8, 9: skipped
    $sheet->setCellValue("J$row", 'Prob IT');               // 10: fixed text
    // 11: skipped
    $sheet->setCellValue("L$row", excelTime($r['start_datetime'])); // 12: start time
    if ($r['end_datetime']) {
        $sheet->setCellValue("M$row", excelTime($r['end_datetime']));   // 13: end time
    }
    // 14, 15: skipped
    // $sheet->setCellValue("P$row", $r['comment']);           // 16: comment

    $sheet->getStyle("L$row:M$row")
        ->getNumberFormat()
        ->setFormatCode(NumberFormat::FORMAT_DATE_TIME3); // h:mm
    $row++;
}

foreach (range('G', 'P') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="blackout-records-' . date('Y-m-d') . '.xlsx"');
header('Cache-Control: max-age=0');

(new Xlsx($spreadsheet))->save('php://output');
exit;
