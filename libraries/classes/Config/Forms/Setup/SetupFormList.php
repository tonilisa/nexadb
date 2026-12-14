<?php
/**
 * Setup preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Setup;

use nexadb\Config\Forms\BaseFormList;

class SetupFormList extends BaseFormList
{
    /** @var string[] */
    protected static $all = [
        'Config',
        'Export',
        'Features',
        'Import',
        'Main',
        'Navi',
        'Servers',
        'Sql',
    ];
    /** @var string */
    protected static $ns = 'nexadb\\Config\\Forms\\Setup\\';
}
