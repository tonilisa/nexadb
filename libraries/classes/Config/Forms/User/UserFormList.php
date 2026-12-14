<?php
/**
 * User preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\User;

use nexadb\Config\Forms\BaseFormList;

class UserFormList extends BaseFormList
{
    /** @var string[] */
    protected static $all = [
        'Features',
        'Sql',
        'Navi',
        'Main',
        'Export',
        'Import',
    ];
    /** @var string */
    protected static $ns = 'nexadb\\Config\\Forms\\User\\';
}
