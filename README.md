Markdown# Zabbix Hosts → Excel Export Feature

A built-in Zabbix web interface extension that allows one-click export of **all host details** directly to a fully formatted **Excel (.xlsx)** file — no external tools or scripts needed.

Built with PHP and the official Zabbix API, seamlessly integrated into the Zabbix frontend.

![Export Menu](img/feature.png)  
_New "Export to Excel" option under Data collection → Export_

## Features

- Export hosts directly from the Zabbix web UI
- Real Excel `.xlsx` file (powered by **PhpSpreadsheet**)
- Includes all visible columns from the standard Hosts list, plus custom fields:
  - System Name
  - Host Name
  - IP Address
  - Nuc Host
  - Link Partner
  - Host Type
  - Host Group
  - Assigned Location
  - Accessorix PDU IP / Host
  - Linux Agent Availability
  - Active/Passive status indicators
  - And more organization-specific fields
- Automatic download with timestamped filename:  
  `zabbix_hosts_20241120_151058.xlsx`
- Handles thousands of hosts efficiently using Zabbix API paging
- No data truncation or formatting issues

## Screenshot of Exported Excel

![Excel Example](img/exportExcel.png)
![Excel Example](img/excelExport.png)

## Requirements

- Zabbix 6.0 or higher (tested on 6.4 LTS and 7.0)
- PHP 7.4+
- Composer-installed `phpoffice/phpspreadsheet`
- Zabbix web user must have API access (usually all UI users do)

## Installation

1. Copy the files to your Zabbix server:
   ```bash
   /usr/share/zabbix/assets/export/
   ```

Install PhpSpreadsheet via Composer in Zabbix root:Bashcd /usr/share/zabbix
composer require phpoffice/phpspreadsheet
Add the new menu item
Edit: /usr/share/zabbix/include/menu.inc.phpInside the Data collection section, add:PHPnew CMenuItem(['Export to Excel' => 'zabbix_hosts_export.php']);
Place zabbix_hosts_export.php in the Zabbix web root (/usr/share/zabbix/)
Ensure file permissions allow the web server to read/execute

Usage

Log in to Zabbix web interface
Go to: Data collection → Export → Export to Excel
The file downloads automatically within seconds
