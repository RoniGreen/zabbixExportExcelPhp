<?php declare(strict_types = 0);

require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * @var CView $this
 */


(new CForm())  // Corrected from CFrom()
    ->setId('downloadForm')
    ->setName('downloadForm')
    ->setMethod('post')
    ->setAction('zabbix.php?action=export.toexcel')
    ->addItem(new CSubmit('export', _('Export to Excel')))
    ->show();


// if (isset($data) && ($data['export_ready'] === true)) {
// echo "test";
// $file = $data['page']['file'];
// $filename = $data['page']['filename'] ?? 'export.xlsx';

// $spreadsheet = IOFactory::load($file);

// ob_clean();
// ob_end_clean();

// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
// header('Content-Disposition: attachment; filename="' . $filename . '"');
// // header('Content-Length: ' . filesize($fullPath));
// header('Cache-Control: max-age=0');

// header('X-Content-Type-Options: nosniff');
// header('Cross-Origin-Resource-Policy: same-origin');

// header('Cache-Control: no-cache, no-store, must-revalidate');
// header('Pragma: no-cache');
// header('Expires: 0');

// $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
// $writer->save('php://output');

// $spreadsheet->disconnectWorksheets();
// unset($spreadsheet);
// // unlink($filesDir);
// exit();

//     readfile($file);
//     exit;
// }
?>
