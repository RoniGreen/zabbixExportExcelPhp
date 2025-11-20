<?php
       
       namespace Modules\ExportToExcel;
       
       use Zabbix\Core\CModule,
           APP,
           CMenu,
           CMenuItem;
       
       class Module extends CModule {
       
           public function init(): void {
               APP::Component()->get('menu.main')
                   ->findOrAdd(_('Reports'))
                   ->getSubmenu()
                   ->insertAfter(_('Notifications'),
                       (new CMenuItem(_('Import/Export to Excel')))->setSubMenu(
                           new CMenu([
                               (new CMenuItem(_('Export')))->setAction('export.toexcel'),
                               (new CMenuItem(_('Import')))->setAction('export.toexcel')

                           ])
                       )
                   );
           }
       }
