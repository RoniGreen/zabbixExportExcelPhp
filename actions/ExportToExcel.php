<?php declare(strict_types = 0);

namespace Modules\ExportToExcel\Actions;

require __DIR__ . '/../vendor/autoload.php';

use CController;
use CControllerResponseData;
use Confirm\ZabbixApi\ZabbixApi;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class ExportToExcel extends CController
{


    public function init(): void
    {
        $this->disableCsrfValidation();
        
    }

    protected function checkInput(): bool
    {
        return true;
    }

    protected function checkPermissions(): bool
    {
        return true;
    }

    protected function doAction() : void { 
       
        // $datatest = ['test' => 'hi'];

       

        // if ($this->hasInput('export')) {
            try {
                                        

                // Zabbix API credentials
                $url = 'http://yyyy.jer.intel.com/zabbix/api_jsonrpc.php';
                $username = 'yyyy';
                $password = '';
                $token = '';
    
                $api = new ZabbixApi($url, $username, $password, $username, $password, $token);
            
                // Fetch host data
                $hosts = $api->hostGet([
                    'output' => ['hostid', 'name', 'status'],
                    'selectInterfaces' => ['ip'],
                    'selectInventory' => [
                        'alias',
                        'contract_number',
                        'software',
                        'software_app_e',
                        'name',
                        'location',
                        'os_short',
                        'hardware',
                        'software_app_a',
                        'software_app_d'
                    ],
                    'selectItems' => ['itemid', 'name', 'key_', 'lastvalue'],
                    'sortfield' => 'hostid',
                    'sortorder' => 'ASC',
                    'groupids' => [24, 27, 31, 32, 33, 37, 38, 39, 40, 41, 42, 43, 44, 45, 47, 48, 51],
                    'templateids' => [10896],
                ]);
            
                // if (!$hosts) {
                //     $data = ['error' => 'No hosts found.'];
                //     $this->setResponse(new CControllerResponseData($data));
                //     return;
                // }
            
                // Process host data
                $dataToExcel = [];
                foreach ($hosts as $host) {
                    $hostData = [
                        'System Availability' => $host['status'] == '0' ? 'Up (1)' : 'Down (2)',
                        'System Name' => $host['name'],
                        'IP' => $host['interfaces'][0]['ip'] ?? '',
                        'Nuc Hostname' => $host['inventory']['alias'] ?? '',
                        'Link Partner' => $host['inventory']['contract_number'] ?? '',
                        'Host Type' => $host['inventory']['software_app_d'] ?? '',
                        'Group' => $host['inventory']['software_app_e'] ?? '',
                        'Assign to' => $host['inventory']['name'] ?? '',
                        'Location' => $host['inventory']['location'] ?? '',
                        'Accessories' => $host['inventory']['os_short'] ?? '',
                        'PDU IP' => $host['inventory']['hardware'] ?? '',
                        'PDU Host Port' => $host['inventory']['software_app_a'] ?? '',
                    ];
    
                    foreach ($host['items'] as $item) {
                        if ($item['name'] === 'Linux: Active agent availability') {
                            $hostData['Linux: Active agent availability'] = $item['lastvalue'];
                        }
                        // Add other conditions for specific items as needed
                    }
                    $dataToExcel[] = $hostData;
                    }
    
                
                        
                        
                        
            
                // Generate Excel file
                [$filename, $fullPath] = $this->exportToExcel($dataToExcel);
      
            


                $data = [
                    'export_ready' => true,
                    'page' => [
                        'file' => $fullPath,
                        'filename' => $filename,
                        'type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                    ]
                    ];
                
                    
                    
                $this->setResponse(new CControllerResponseData($data));
                
                
            
            } catch (\Exception $e) {
                    // Handle error
               $this->setResponse(new CControllerResponseData([
                'export_ready' => true,
                'error' => $e->getMessage()
               ]));
            }
            // $this-setResponse(new CControllerResponseData($datatest));


        // } else {
        //     // initial state
        //     echo "else";
        //     $data = ['test' => 'hi'];
        //     $this->setResponse(new CControllerResponseData($data));
        // }
                
        
            
        }


    /**
     * Exports data to Excel file and returns file path
     */
    private function exportToExcel(array $data): array
    {
        try {
            // Create Excel file
            $spreadsheet = new Spreadsheet();

            $sheet = $spreadsheet->getActiveSheet();

            // Add headers
            $headers = array_keys($data[0]);
            
            foreach ($headers as $col => $header) {
                $sheet->setCellValue([$col + 1, 1], $header);
            }

            foreach ($data as $rowIndex => $row) {
                foreach(array_values($row) as $colIndex => $value) {
                   $sheet->setCellValue([$colIndex + 1, $rowIndex + 2], $value);
                }
            }
        
            // File path
            $current_time = date('Ymd_His');
            $filename = "zabbix_hosts_$current_time.xlsx";
            
            $moduleDir = dirname(dirname(__FILE__));
            $filesDir = $moduleDir . '/reports';

            $fullPath = $filesDir . '/' . $filename;

            // Save Excel file
            $writer = new Xlsx($spreadsheet);
            
            // $writer->save($fullPath);
            ob_clean();
            ob_end_clean();

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            // header('Content-Length: ' . filesize($fullPath));
            header('Cache-Control: max-age=0');
            
            header('X-Content-Type-Options: nosniff');
            header('Cross-Origin-Resource-Policy: same-origin');

            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            $writer->save('php://output');

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
            // unlink($filesDir);
            exit();
            

            

            // Return URL for downloading
            return [$filename, $fullPath];
        } catch (\Exception $e) {
            return null;
        }
    }
}