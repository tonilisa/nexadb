<?php
/**
 * User preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Setup;

class SqlForm extends \nexadb\Config\Forms\User\SqlForm
{
    /**
     * @return array
     */
    public static function getForms()
    {
        $result = parent::getForms();
        /* Following are not available to user */
        $result['Sql_queries'][] = 'QueryHistoryDB';

        return $result;
    }
}
