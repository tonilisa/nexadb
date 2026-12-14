<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class RecentlyUsedTablesFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $recent;

    public function __construct(DatabaseName $database, TableName $recent)
    {
        $this->database = $database;
        $this->recent = $recent;
    }
}
