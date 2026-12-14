<?php
/**
 * Page preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Page;

use nexadb\Config\Forms\BaseFormList;

class PageFormList extends BaseFormList
{
    /** @var string[] */
    protected static $all = [
        'Browse',
        'DbStructure',
        'Edit',
        'Export',
        'Import',
        'Navi',
        'Sql',
        'TableStructure',
    ];
    /** @var string */
    protected static $ns = 'nexadb\\Config\\Forms\\Page\\';
}
